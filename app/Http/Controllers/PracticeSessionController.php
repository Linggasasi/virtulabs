<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ModuleAssessmentService;
use App\Services\PracticeSessionService;
use App\Services\VirtuLabCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PracticeSessionController extends Controller
{
    public function store(
        string $slug,
        Request $request,
        PracticeSessionService $sessions,
        VirtuLabCatalog $catalog,
    ): RedirectResponse {
        abort_if($catalog->find($slug) === null, 404);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $sessions->startNew($user, $slug);

        return redirect()
            ->route('virtulab.lab', $slug)
            ->with('status', 'Sesi praktik baru dimulai. Kuota AI untuk sesi ini kembali tersedia.');
    }

    public function complete(
        string $slug,
        Request $request,
        VirtuLabCatalog $catalog,
        ModuleAssessmentService $assessments,
    ): RedirectResponse {
        abort_if($catalog->find($slug) === null, 404);

        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $progress = $assessments->progress($user, $slug);

        abort_if(
            $progress['pretest_count'] > 0 && $progress['pretest_score'] === null,
            409,
            'Selesaikan pretest sebelum menutup praktikum.',
        );

        $assessments->markPracticeCompleted($user, $slug);

        return redirect()
            ->route('virtulab.lab', $slug)
            ->with('status', 'Praktikum ditandai selesai. Posttest sekarang dapat dikerjakan.');
    }
}
