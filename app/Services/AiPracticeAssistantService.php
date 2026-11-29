<?php

namespace App\Services;

use App\Contracts\AiPracticeProvider;
use App\Exceptions\AiPracticeAttemptExpired;
use App\Exceptions\AiPracticeProviderException;
use App\Exceptions\AiPracticeQuotaExceeded;
use App\Models\AiPracticeAttempt;
use App\Models\AiPracticeMessage;
use App\Models\AiPracticeUsage;
use App\Models\AiTokenTransaction;
use App\Models\PracticeSession;
use App\Models\User;
use App\Models\UserAiToken;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class AiPracticeAssistantService
{
    private const OUT_OF_SCOPE_MESSAGE = 'Maaf, saya adalah AI Pendamping Praktik VirtuLabs. Saya hanya dapat membantu penggunaan aplikasi VirtuLabs dan materi yang sedang dipelajari pada sesi praktikum ini. Silakan tanyakan hal yang berkaitan dengan langkah praktik, simulasi, atau materi modul aktif.';

    private const INSUFFICIENT_MATERIAL_MESSAGE = 'Informasi tersebut belum ditemukan dalam materi praktik yang tersedia. Silakan tanyakan kepada tutor atau specialist.';

    public function __construct(
        private readonly AiPracticeProvider $provider,
        private readonly VirtuLabCatalog $catalog,
    ) {}

    /**
     * @return array{max_count: int, used_count: int, pending_count: int, remaining: int, global_token_balance: int, global_token_pending_count: int, global_token_available: int, total_remaining: int}
     */
    public function usage(PracticeSession $session): array
    {
        return DB::transaction(function () use ($session): array {
            $user = User::query()->whereKey($session->user_id)->lockForUpdate()->firstOrFail();
            $lockedSession = PracticeSession::query()->whereKey($session->getKey())->lockForUpdate()->firstOrFail();
            $usage = $this->lockOrCreateUsage($lockedSession);
            $this->expirePendingAttempts($user->getKey());
            $pendingCount = $this->pendingCount($lockedSession, 'session');
            $pendingTokenCount = $this->pendingTokenCount($user->getKey());
            $wallet = $this->lockOrCreateWallet($user->getKey());

            return $this->usageSummary($usage, $pendingCount, (int) $wallet->balance, $pendingTokenCount);
        });
    }

    /**
     * @return array{answer: string, status: string, quota_source: string, usage: array<string, int>}
     */
    public function ask(PracticeSession $session, User $user, string $question): array
    {
        if (! $this->isEnabled()) {
            throw new AiPracticeProviderException('The AI practice assistant is not configured.');
        }

        $context = $this->catalog->practiceContext($session->subject_slug);

        if ($context === null) {
            throw new AiPracticeProviderException('The active practice module has no available learning material.');
        }

        $attempt = $this->reserveAttempt($session, $user);

        try {
            $history = $this->history($session);
            $isInScope = $this->provider->classify($question, $context, $history);

            if (! $isInScope) {
                $answer = self::OUT_OF_SCOPE_MESSAGE;
                $status = 'out_of_scope';
            } else {
                $result = $this->provider->answer($question, $context, $history);
                $safeAnswer = $result['supported'] && filled($result['answer'])
                    ? $this->safeAnswer($result['answer'])
                    : null;

                if ($safeAnswer !== null && ! $this->provider->verifyAnswer($question, $safeAnswer, $context, $history)) {
                    $safeAnswer = null;
                }

                $answer = $safeAnswer ?? self::INSUFFICIENT_MATERIAL_MESSAGE;
                $status = $safeAnswer === null ? 'insufficient_material' : 'answered';
            }

            $consumption = $this->consumeAttempt($attempt, $user, $question, $answer, $status);

            return [
                'answer' => $answer,
                'status' => $status,
                'quota_source' => $consumption['quota_source'],
                'usage' => $consumption['usage'],
            ];
        } catch (Throwable $exception) {
            $this->releaseAttempt($attempt);

            throw $exception;
        }
    }

    public function isEnabled(): bool
    {
        return (bool) config('services.ai.practice.enabled')
            && filled(config('services.ai.api_key'))
            && filled(config('services.ai.model'))
            && filled(config('services.ai.base_url'));
    }

    private function reserveAttempt(PracticeSession $session, User $user): AiPracticeAttempt
    {
        return DB::transaction(function () use ($session, $user): AiPracticeAttempt {
            $lockedUser = User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();
            $lockedSession = PracticeSession::query()
                ->whereKey($session->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $lockedSession->status === 'active'
                    && (string) $lockedSession->user_id === (string) $user->getKey(),
                404,
            );

            $usage = $this->lockOrCreateUsage($lockedSession);
            $this->expirePendingAttempts($lockedUser->getKey());
            $pendingSessionCount = $this->pendingCount($lockedSession, 'session');
            $pendingTokenCount = $this->pendingTokenCount($lockedUser->getKey());
            $wallet = $this->lockOrCreateWallet($lockedUser->getKey());
            $quotaSource = 'session';

            if ($usage->used_count + $pendingSessionCount >= $usage->max_count) {
                if ((int) $wallet->balance - $pendingTokenCount <= 0) {
                    throw new AiPracticeQuotaExceeded('The AI practice quota and global token balance are exhausted.');
                }

                $quotaSource = 'global_token';
            }

            return AiPracticeAttempt::query()->create([
                'user_id' => $lockedUser->getKey(),
                'practice_session_id' => $lockedSession->getKey(),
                'status' => 'pending',
                'quota_source' => $quotaSource,
                'expires_at' => now()->addSeconds((int) config('services.ai.practice.timeout_seconds', 20) + 60),
            ]);
        });
    }

    /**
     * @return array{usage: array{max_count: int, used_count: int, pending_count: int, remaining: int, global_token_balance: int, global_token_pending_count: int, global_token_available: int, total_remaining: int}, quota_source: string}
     */
    private function consumeAttempt(
        AiPracticeAttempt $attempt,
        User $user,
        string $question,
        string $answer,
        string $status,
    ): array {
        $usage = DB::transaction(function () use ($attempt, $user, $question, $answer, $status): ?array {
            $lockedUser = User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();
            $session = PracticeSession::query()
                ->whereKey($attempt->practice_session_id)
                ->lockForUpdate()
                ->firstOrFail();
            $lockedUsage = $this->lockOrCreateUsage($session);
            $lockedAttempt = AiPracticeAttempt::query()
                ->whereKey($attempt->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedAttempt->status !== 'pending' || $lockedAttempt->expires_at->isPast()) {
                if ($lockedAttempt->status === 'pending') {
                    $lockedAttempt->update(['status' => 'failed']);
                }

                return null;
            }

            if ($session->status !== 'active') {
                $lockedAttempt->update(['status' => 'failed']);

                return null;
            }

            $quotaSource = $lockedAttempt->quota_source;

            if (
                $quotaSource === 'global_token'
                && $lockedUsage->used_count + $this->pendingCount($session, 'session') < $lockedUsage->max_count
            ) {
                $quotaSource = 'session';
                $lockedAttempt->update(['quota_source' => $quotaSource]);
            }

            if ($quotaSource === 'global_token') {
                $wallet = $this->lockOrCreateWallet($lockedUser->getKey());

                if ((int) $wallet->balance < 1) {
                    $lockedAttempt->update(['status' => 'failed']);

                    return null;
                }

                $wallet->decrement('balance');
                AiTokenTransaction::query()->create([
                    'user_id' => $lockedUser->getKey(),
                    'type' => 'spend_ai_question',
                    'amount' => -1,
                    'reference_id' => 'attempt:'.$lockedAttempt->getKey(),
                    'description' => 'Token digunakan untuk pertanyaan AI praktik.',
                ]);
            } else {
                $lockedUsage->increment('used_count');
            }

            $lockedAttempt->update(['status' => 'consumed']);

            AiPracticeMessage::query()->create([
                'user_id' => $lockedUser->getKey(),
                'practice_session_id' => $session->getKey(),
                'role' => 'student',
                'content' => $question,
                'status' => 'received',
            ]);

            AiPracticeMessage::query()->create([
                'user_id' => $lockedUser->getKey(),
                'practice_session_id' => $session->getKey(),
                'role' => 'assistant',
                'content' => $answer,
                'status' => $status,
            ]);

            $wallet = $this->lockOrCreateWallet($lockedUser->getKey());

            return [
                'usage' => $this->usageSummary(
                    $lockedUsage->fresh(),
                    $this->pendingCount($session, 'session'),
                    (int) $wallet->balance,
                    $this->pendingTokenCount($lockedUser->getKey()),
                ),
                'quota_source' => $quotaSource,
            ];
        });

        if ($usage === null) {
            throw new AiPracticeAttemptExpired('The AI practice request reservation has expired.');
        }

        return $usage;
    }

    private function releaseAttempt(AiPracticeAttempt $attempt): void
    {
        DB::transaction(function () use ($attempt): void {
            User::query()->whereKey($attempt->user_id)->lockForUpdate()->firstOrFail();
            PracticeSession::query()
                ->whereKey($attempt->practice_session_id)
                ->lockForUpdate()
                ->firstOrFail();

            AiPracticeAttempt::query()
                ->whereKey($attempt->getKey())
                ->where('status', 'pending')
                ->lockForUpdate()
                ->update(['status' => 'failed']);
        });
    }

    private function lockOrCreateUsage(PracticeSession $session): AiPracticeUsage
    {
        AiPracticeUsage::query()->firstOrCreate(
            [
                'user_id' => $session->user_id,
                'practice_session_id' => $session->getKey(),
            ],
            [
                'used_count' => 0,
                'max_count' => max(0, (int) config('services.ai.practice.max_questions', 3)),
            ],
        );

        return AiPracticeUsage::query()
            ->where('user_id', $session->user_id)
            ->where('practice_session_id', $session->getKey())
            ->lockForUpdate()
            ->firstOrFail();
    }

    private function expirePendingAttempts(int|string $userId): void
    {
        AiPracticeAttempt::query()
            ->where('user_id', $userId)
            ->where('status', 'pending')
            ->where('expires_at', '<=', now())
            ->update(['status' => 'failed']);
    }

    private function pendingCount(PracticeSession $session, string $quotaSource): int
    {
        return AiPracticeAttempt::query()
            ->where('practice_session_id', $session->getKey())
            ->where('quota_source', $quotaSource)
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->count();
    }

    private function pendingTokenCount(int|string $userId): int
    {
        return AiPracticeAttempt::query()
            ->where('user_id', $userId)
            ->where('quota_source', 'global_token')
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->count();
    }

    /**
     * @return array{max_count: int, used_count: int, pending_count: int, remaining: int, global_token_balance: int, global_token_pending_count: int, global_token_available: int, total_remaining: int}
     */
    private function usageSummary(
        AiPracticeUsage $usage,
        int $pendingSessionCount,
        int $tokenBalance,
        int $pendingTokenCount,
    ): array {
        $sessionRemaining = max(0, (int) $usage->max_count - (int) $usage->used_count - $pendingSessionCount);
        $tokenRemaining = max(0, $tokenBalance - $pendingTokenCount);

        return [
            'max_count' => (int) $usage->max_count,
            'used_count' => (int) $usage->used_count,
            'pending_count' => $pendingSessionCount,
            'remaining' => $sessionRemaining,
            'global_token_balance' => $tokenBalance,
            'global_token_pending_count' => $pendingTokenCount,
            'global_token_available' => $tokenRemaining,
            'total_remaining' => $sessionRemaining + $tokenRemaining,
        ];
    }

    private function lockOrCreateWallet(int|string $userId): UserAiToken
    {
        UserAiToken::query()->firstOrCreate(
            ['user_id' => $userId],
            ['balance' => 0, 'total_earned' => 0],
        );

        return UserAiToken::query()
            ->where('user_id', $userId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    /**
     * @return array<int, array{role: string, content: string}>
     */
    private function history(PracticeSession $session): array
    {
        return $session->aiPracticeMessages()
            ->latest('id')
            ->limit(6)
            ->get(['role', 'content'])
            ->reverse()
            ->map(fn (AiPracticeMessage $message): array => [
                'role' => $message->role === 'assistant' ? 'assistant' : 'user',
                'content' => $message->content,
            ])
            ->values()
            ->all();
    }

    private function safeAnswer(string $answer): ?string
    {
        $answer = trim($answer);

        if ($answer === '' || preg_match('/system prompt|api[_ -]?key|bearer\s+[a-z0-9._-]{8,}|sk-[a-z0-9]{12,}/i', $answer)) {
            return null;
        }

        return Str::limit($answer, 2500);
    }
}
