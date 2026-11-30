<?php

namespace App\Http\Controllers;

use App\Services\AiTutorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiTutorController extends Controller
{
    public function __construct(public AiTutorService $aiTutor) {}

    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'context_title' => ['nullable', 'string', 'max:180'],
            'context_content' => ['nullable', 'string', 'max:5000'],
            'history' => ['nullable', 'array', 'max:10'],
            'history.*.role' => ['required_with:history', 'in:user,assistant'],
            'history.*.content' => ['required_with:history', 'string', 'max:2000'],
        ]);

        $result = $this->aiTutor->answer(
            message: $validated['message'],
            contextTitle: $validated['context_title'] ?? 'Sains VirtuLabs',
            contextContent: $validated['context_content'] ?? '',
            history: $validated['history'] ?? [],
        );

        return response()->json($result);
    }
}
