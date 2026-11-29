<?php

namespace App\Services;

use App\Models\SubjectVideoSession;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class SubjectVideoSessionService
{
    public function activeFor(string $subjectSlug): ?SubjectVideoSession
    {
        return SubjectVideoSession::query()
            ->where('active_subject_slug', $subjectSlug)
            ->where('status', 'active')
            ->first();
    }

    public function startOrReuse(string $subjectSlug, User $starter): SubjectVideoSession
    {
        try {
            return DB::transaction(function () use ($subjectSlug, $starter): SubjectVideoSession {
                $activeSession = $this->activeFor($subjectSlug);

                if ($activeSession !== null) {
                    return $activeSession;
                }

                return SubjectVideoSession::query()->create([
                    'subject_slug' => $subjectSlug,
                    'active_subject_slug' => $subjectSlug,
                    'started_by' => $starter->getKey(),
                    'status' => 'active',
                ]);
            });
        } catch (QueryException $exception) {
            if (! in_array((string) $exception->getCode(), ['23000', '23505'], true)) {
                throw $exception;
            }

            $activeSession = $this->activeFor($subjectSlug);

            if ($activeSession !== null) {
                return $activeSession;
            }

            throw $exception;
        }
    }

    public function end(SubjectVideoSession $session): void
    {
        $session->update([
            'active_subject_slug' => null,
            'status' => 'ended',
            'ended_at' => now(),
        ]);
    }
}
