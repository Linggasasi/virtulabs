<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\SubmitModuleAssessmentRequest;
use App\Models\User;
use App\Services\ModuleAssessmentService;
use App\Services\VirtuLabCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ModuleAssessmentController extends Controller
{
    public function show(
        string $slug,
        Request $request,
        VirtuLabCatalog $catalog,
        ModuleAssessmentService $assessments,
    ): JsonResponse {
        abort_if($catalog->find($slug) === null, 404);

        $validated = $request->validate([
            'type' => ['required', 'string', Rule::in(['pretest', 'posttest'])],
        ]);
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $progress = $assessments->progress($user, $slug);

        if ($validated['type'] === 'posttest') {
            abort_if($progress['pretest_score'] === null, 409, 'Selesaikan pretest sebelum mengerjakan posttest.');
            abort_unless($progress['practice_completed'], 409, 'Selesaikan praktikum sebelum mengerjakan posttest.');
        }

        return response()->json([
            ...$assessments->questions($slug, $validated['type']),
            'progress' => $progress,
        ]);
    }

    public function store(
        string $slug,
        SubmitModuleAssessmentRequest $request,
        VirtuLabCatalog $catalog,
        ModuleAssessmentService $assessments,
    ): JsonResponse {
        abort_if($catalog->find($slug) === null, 404);
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $validated = $request->validated();

        return response()->json(
            $assessments->submit($user, $slug, $validated['type'], $validated['answers']),
        );
    }
}
