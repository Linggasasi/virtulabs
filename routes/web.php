<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExperimentController as AdminExperimentController;
use App\Http\Controllers\Admin\MaterialController as AdminMaterialController;
use App\Http\Controllers\Admin\ModuleAssessmentController as AdminModuleAssessmentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AiPracticeAssistantController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\ExperimentController;
use App\Http\Controllers\JitsiVideoCallController;
use App\Http\Controllers\LaboratoryController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\PracticeSessionController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\ModuleAssessmentController as StudentModuleAssessmentController;
use App\Http\Controllers\SubjectVideoCallController;
use App\Http\Controllers\VirtuLabController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingPageController::class)->name('home');

Route::get('/virtulab', [VirtuLabController::class, 'index'])->name('virtulab.index');
Route::get('/virtulab/lab/{slug}', [VirtuLabController::class, 'show'])->name('virtulab.lab');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('register.store');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/laboratories/{laboratory:slug}', [LaboratoryController::class, 'show'])
    ->name('laboratories.show');
Route::get('/materials/{material}', [MaterialController::class, 'show'])
    ->name('materials.show');
Route::get('/experiments/{experiment}', [ExperimentController::class, 'show'])
    ->name('experiments.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardRedirectController::class)->name('dashboard');
    Route::get('/video-call', [JitsiVideoCallController::class, 'general'])
        ->name('video-call.general');
    Route::get('/laboratories/{laboratory:slug}/video-call', [JitsiVideoCallController::class, 'laboratory'])
        ->name('laboratories.video-call');
    Route::post('/virtulab/lab/{slug}/video-call/join', [SubjectVideoCallController::class, 'join'])
        ->name('subject-video-calls.join');
    Route::get('/virtulab/lab/{slug}/video-call/{session}/prejoin', [SubjectVideoCallController::class, 'prejoin'])
        ->whereUuid('session')
        ->name('subject-video-calls.prejoin');
    Route::post('/virtulab/lab/{slug}/video-call/{session}/enter', [SubjectVideoCallController::class, 'enter'])
        ->whereUuid('session')
        ->name('subject-video-calls.enter');
    Route::get('/virtulab/lab/{slug}/video-call/{session}/meeting', [SubjectVideoCallController::class, 'meeting'])
        ->whereUuid('session')
        ->name('subject-video-calls.meeting');
    Route::post('/subject-video-calls/{session}/end', [SubjectVideoCallController::class, 'end'])
        ->whereUuid('session')
        ->name('subject-video-calls.end');

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {
            Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
            Route::get('/users', [UserController::class, 'index'])->name('users.index');
            Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])
                ->name('users.update-role');

            Route::resource('materials', AdminMaterialController::class)->except(['show', 'destroy']);
            Route::resource('experiments', AdminExperimentController::class)->except(['show', 'destroy']);
            Route::resource('assessments', AdminModuleAssessmentController::class)->except(['show']);
        });

    Route::prefix('student')
        ->name('student.')
        ->middleware('role:student')
        ->group(function () {
            Route::get('/dashboard', StudentDashboardController::class)->name('dashboard');
            Route::post('/virtulab/lab/{slug}/practice-sessions', [PracticeSessionController::class, 'store'])
                ->name('virtulab.practice-sessions.store');
            Route::post('/virtulab/lab/{slug}/practice-sessions/complete', [PracticeSessionController::class, 'complete'])
                ->name('virtulab.practice-sessions.complete');
            Route::get('/virtulab/lab/{slug}/assessments', [StudentModuleAssessmentController::class, 'show'])
                ->middleware('throttle:ai-practice')
                ->name('module-assessments.show');
            Route::post('/virtulab/lab/{slug}/assessments', [StudentModuleAssessmentController::class, 'store'])
                ->middleware('throttle:ai-practice')
                ->name('module-assessments.submit');
            Route::get('/practice-sessions/{practiceSession}/ai-assistant', [AiPracticeAssistantController::class, 'show'])
                ->whereUuid('practiceSession')
                ->middleware('throttle:ai-practice')
                ->name('practice-sessions.ai-assistant.show');
            Route::post('/practice-sessions/{practiceSession}/ai-assistant/messages', [AiPracticeAssistantController::class, 'store'])
                ->whereUuid('practiceSession')
                ->middleware('throttle:ai-practice')
                ->name('practice-sessions.ai-assistant.messages.store');
        });
});
