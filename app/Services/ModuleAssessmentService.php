<?php

namespace App\Services;

use App\Models\AiTokenTransaction;
use App\Models\ModuleAssessment;
use App\Models\PracticeSession;
use App\Models\StudentAssessmentAttempt;
use App\Models\User;
use App\Models\UserAiToken;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ModuleAssessmentService
{
    /**
     * @return array{
     *     pretest_count: int,
     *     posttest_count: int,
     *     pretest_score: int|null,
     *     posttest_score: int|null,
     *     practice_completed: bool,
     *     reward_claimed: bool,
     *     token_balance: int
     * }
     */
    public function progress(User $user, string $moduleSlug): array
    {
        $questionCounts = ModuleAssessment::query()
            ->where('module_slug', $moduleSlug)
            ->selectRaw('type, COUNT(*) AS question_count')
            ->groupBy('type')
            ->pluck('question_count', 'type');
        $attempt = StudentAssessmentAttempt::query()
            ->whereBelongsTo($user)
            ->where('module_slug', $moduleSlug)
            ->first();

        return [
            'pretest_count' => (int) ($questionCounts['pretest'] ?? 0),
            'posttest_count' => (int) ($questionCounts['posttest'] ?? 0),
            'pretest_score' => $attempt?->pretest_score === null ? null : (int) $attempt->pretest_score,
            'posttest_score' => $attempt?->posttest_score === null ? null : (int) $attempt->posttest_score,
            'practice_completed' => PracticeSession::query()
                ->whereBelongsTo($user)
                ->where('subject_slug', $moduleSlug)
                ->whereNotNull('practice_completed_at')
                ->exists(),
            'reward_claimed' => (bool) ($attempt?->is_reward_claimed ?? false),
            'token_balance' => (int) (UserAiToken::query()->whereBelongsTo($user)->value('balance') ?? 0),
        ];
    }

    /**
     * @return array{
     *     available: bool,
     *     type: string,
     *     questions: array<int, array{id: int, question_text: string, options: array<string, string>}>
     * }
     */
    public function questions(string $moduleSlug, string $type): array
    {
        $questions = ModuleAssessment::query()
            ->where('module_slug', $moduleSlug)
            ->where('type', $type)
            ->orderBy('id')
            ->get(['id', 'question_text', 'options']);

        return [
            'available' => $questions->isNotEmpty(),
            'type' => $type,
            'questions' => $questions
                ->map(fn (ModuleAssessment $question): array => [
                    'id' => (int) $question->getKey(),
                    'question_text' => $question->question_text,
                    'options' => $question->options,
                ])
                ->all(),
        ];
    }

    /**
     * @param  array<int|string, string>  $answers
     * @return array{score: int, submitted_score: int, reward_earned: bool, progress: array<string, mixed>}
     */
    public function submit(User $user, string $moduleSlug, string $type, array $answers): array
    {
        return DB::transaction(function () use ($user, $moduleSlug, $type, $answers): array {
            User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();

            $questions = ModuleAssessment::query()
                ->where('module_slug', $moduleSlug)
                ->where('type', $type)
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id', 'options', 'correct_option']);

            abort_if($questions->isEmpty(), 409, 'Soal evaluasi ini belum tersedia.');

            $expectedIds = array_map('intval', $questions->modelKeys());
            $submittedIds = array_map('intval', array_keys($answers));
            sort($expectedIds);
            sort($submittedIds);

            if ($expectedIds !== $submittedIds) {
                throw ValidationException::withMessages([
                    'answers' => 'Jawab semua soal evaluasi yang tersedia.',
                ]);
            }

            foreach ($questions as $question) {
                if (! in_array($answers[$question->getKey()], array_keys($question->options), true)) {
                    throw ValidationException::withMessages([
                        'answers' => 'Pilih jawaban yang tersedia untuk setiap soal.',
                    ]);
                }
            }

            $attempt = StudentAssessmentAttempt::query()->firstOrCreate(
                [
                    'user_id' => $user->getKey(),
                    'module_slug' => $moduleSlug,
                ],
                ['is_reward_claimed' => false],
            );
            $attempt = StudentAssessmentAttempt::query()
                ->whereKey($attempt->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($type === 'posttest') {
                abort_if($attempt->pretest_score === null, 409, 'Selesaikan pretest sebelum mengerjakan posttest.');
                abort_unless(
                    PracticeSession::query()
                        ->whereBelongsTo($user)
                        ->where('subject_slug', $moduleSlug)
                        ->whereNotNull('practice_completed_at')
                        ->exists(),
                    409,
                    'Selesaikan praktikum sebelum mengerjakan posttest.',
                );
            }

            $correctCount = $questions->filter(
                fn (ModuleAssessment $question): bool => $answers[$question->getKey()] === $question->correct_option,
            )->count();
            $submittedScore = (int) floor($correctCount * 100 / $questions->count());
            $scoreColumn = $type.'_score';
            $submittedAtColumn = $type.'_submitted_at';
            $bestScore = max((int) ($attempt->{$scoreColumn} ?? 0), $submittedScore);

            $attempt->update([
                $scoreColumn => $bestScore,
                $submittedAtColumn => now(),
                'completed_at' => $attempt->pretest_score !== null || $type === 'pretest'
                    ? ($attempt->posttest_score !== null || $type === 'posttest' ? now() : null)
                    : null,
            ]);
            $attempt->refresh();
            $rewardEarned = false;

            if (
                (int) $attempt->pretest_score === 100
                && (int) $attempt->posttest_score === 100
                && ! $attempt->is_reward_claimed
            ) {
                $wallet = $this->lockOrCreateWallet($user);
                $wallet->increment('balance');
                $wallet->increment('total_earned');

                AiTokenTransaction::query()->create([
                    'user_id' => $user->getKey(),
                    'type' => 'earn_perfect_test',
                    'amount' => 1,
                    'reference_id' => $moduleSlug,
                    'description' => 'Reward nilai sempurna pretest dan posttest.',
                ]);

                $attempt->update(['is_reward_claimed' => true]);
                $rewardEarned = true;
            }

            return [
                'score' => (int) $attempt->getAttribute($scoreColumn),
                'submitted_score' => $submittedScore,
                'reward_earned' => $rewardEarned,
                'progress' => $this->progress($user, $moduleSlug),
            ];
        });
    }

    public function markPracticeCompleted(User $user, string $moduleSlug): PracticeSession
    {
        return DB::transaction(function () use ($user, $moduleSlug): PracticeSession {
            User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();

            $session = PracticeSession::query()
                ->where('active_key', $user->getKey().':'.$moduleSlug)
                ->lockForUpdate()
                ->firstOrFail();

            $session->update(['practice_completed_at' => $session->practice_completed_at ?? now()]);

            return $session;
        });
    }

    private function lockOrCreateWallet(User $user): UserAiToken
    {
        UserAiToken::query()->firstOrCreate(
            ['user_id' => $user->getKey()],
            ['balance' => 0, 'total_earned' => 0],
        );

        return UserAiToken::query()
            ->whereBelongsTo($user)
            ->lockForUpdate()
            ->firstOrFail();
    }
}
