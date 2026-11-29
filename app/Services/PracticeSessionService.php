<?php

namespace App\Services;

use App\Models\AiPracticeMessage;
use App\Models\PracticeSession;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PracticeSessionService
{
    public function startOrReuse(User $user, string $subjectSlug): PracticeSession
    {
        return DB::transaction(function () use ($user, $subjectSlug): PracticeSession {
            User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();

            $activeKey = $this->activeKey($user, $subjectSlug);
            $activeSession = PracticeSession::query()
                ->where('active_key', $activeKey)
                ->lockForUpdate()
                ->first();

            if ($activeSession !== null) {
                return $activeSession;
            }

            return PracticeSession::query()->create([
                'user_id' => $user->getKey(),
                'subject_slug' => $subjectSlug,
                'active_key' => $activeKey,
                'status' => 'active',
                'started_at' => now(),
            ]);
        });
    }

    public function startNew(User $user, string $subjectSlug): PracticeSession
    {
        return DB::transaction(function () use ($user, $subjectSlug): PracticeSession {
            User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();

            $activeKey = $this->activeKey($user, $subjectSlug);
            $activeSession = PracticeSession::query()
                ->where('active_key', $activeKey)
                ->lockForUpdate()
                ->first();

            if ($activeSession !== null) {
                $activeSession->update([
                    'active_key' => null,
                    'status' => 'ended',
                    'ended_at' => now(),
                ]);
                AiPracticeMessage::query()
                    ->where('practice_session_id', $activeSession->getKey())
                    ->delete();
            }

            return PracticeSession::query()->create([
                'user_id' => $user->getKey(),
                'subject_slug' => $subjectSlug,
                'active_key' => $activeKey,
                'status' => 'active',
                'started_at' => now(),
            ]);
        });
    }

    private function activeKey(User $user, string $subjectSlug): string
    {
        return $user->getKey().':'.$subjectSlug;
    }
}
