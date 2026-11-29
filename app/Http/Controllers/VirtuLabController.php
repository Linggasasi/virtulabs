<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ModuleAssessmentService;
use App\Services\PracticeSessionService;
use App\Services\SubjectVideoSessionService;
use App\Services\VirtuLabCatalog;
use App\UserRole;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VirtuLabController extends Controller
{
    public function index(VirtuLabCatalog $catalog): View
    {
        return view('virtulab.dashboard', [
            'labs' => $catalog->all(),
            'pageTitle' => 'Dashboard',
        ]);
    }

    public function show(
        string $slug,
        Request $request,
        VirtuLabCatalog $catalog,
        ModuleAssessmentService $assessments,
        PracticeSessionService $practiceSessions,
        SubjectVideoSessionService $videoSessions,
    ): View {
        $lab = $catalog->find($slug);
        abort_if($lab === null, 404);

        $user = $request->user();
        $activePracticeSession = $user instanceof User && $user->role === UserRole::Student
            ? $practiceSessions->startOrReuse($user, $slug)
            : null;
        $assessmentProgress = $user instanceof User && $user->role === UserRole::Student
            ? $assessments->progress($user, $slug)
            : null;

        return view('virtulab.lab', [
            'lab' => $lab,
            'labs' => $catalog->all(),
            'pageTitle' => $lab['name'],
            'activeVideoSession' => $videoSessions->activeFor($slug),
            'activePracticeSession' => $activePracticeSession,
            'assessmentProgress' => $assessmentProgress,
            'aiPracticeEnabled' => (bool) config('services.ai.practice.enabled')
                && filled(config('services.ai.api_key'))
                && filled(config('services.ai.model')),
        ]);
    }
}
