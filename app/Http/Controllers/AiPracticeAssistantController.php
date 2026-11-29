<?php

namespace App\Http\Controllers;

use App\Exceptions\AiPracticeAttemptExpired;
use App\Exceptions\AiPracticeProviderException;
use App\Exceptions\AiPracticeQuotaExceeded;
use App\Models\PracticeSession;
use App\Models\User;
use App\Services\AiPracticeAssistantService;
use App\Services\VirtuLabCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiPracticeAssistantController extends Controller
{
    public function show(
        PracticeSession $practiceSession,
        Request $request,
        AiPracticeAssistantService $assistant,
        VirtuLabCatalog $catalog,
    ): JsonResponse {
        $this->authorizeSession($practiceSession, $request);

        $messages = $practiceSession->aiPracticeMessages()
            ->oldest('id')
            ->get(['id', 'role', 'content', 'status', 'created_at']);

        return response()->json([
            'enabled' => $assistant->isEnabled(),
            'material_available' => $catalog->practiceContext($practiceSession->subject_slug) !== null,
            'usage' => $assistant->usage($practiceSession),
            'messages' => $messages,
        ]);
    }

    public function store(
        PracticeSession $practiceSession,
        Request $request,
        AiPracticeAssistantService $assistant,
    ): JsonResponse {
        $user = $this->authorizeSession($practiceSession, $request);
        abort_unless($practiceSession->status === 'active', 409, 'Sesi praktik ini sudah ditutup.');

        $validated = $request->validate([
            'question' => ['required', 'string', 'max:2000'],
        ]);

        try {
            $result = $assistant->ask($practiceSession, $user, $validated['question']);
        } catch (AiPracticeQuotaExceeded) {
            return response()->json([
                'message' => 'Kesempatan bertanya kepada AI untuk sesi praktikum ini sudah habis.',
                'usage' => $assistant->usage($practiceSession),
            ], 429);
        } catch (AiPracticeProviderException|AiPracticeAttemptExpired) {
            return response()->json([
                'message' => 'Layanan AI sedang bermasalah. Kuota tidak dikurangi; silakan coba lagi nanti.',
                'usage' => $assistant->usage($practiceSession),
            ], 503);
        }

        return response()->json([
            'message' => $result['answer'],
            'status' => $result['status'],
            'quota_source' => $result['quota_source'],
            'usage' => $result['usage'],
        ]);
    }

    private function authorizeSession(PracticeSession $practiceSession, Request $request): User
    {
        $user = $request->user();

        abort_unless(
            $user instanceof User && (string) $practiceSession->user_id === (string) $user->getKey(),
            404,
        );

        return $user;
    }
}
