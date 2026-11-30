<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExperimentController as AdminExperimentController;
use App\Http\Controllers\Admin\JitsiCallController as AdminJitsiCallController;
use App\Http\Controllers\Admin\MaterialController as AdminMaterialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AiTutorController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\ExperimentController;
use App\Http\Controllers\JitsiCallController;
use App\Http\Controllers\LaboratoryController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MentorCallController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\VirtuLabController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingPageController::class)->name('home');

Route::get('/virtulab', [VirtuLabController::class, 'index'])->name('virtulab.index');
Route::get('/virtulab/lab/{slug}', [VirtuLabController::class, 'show'])->name('virtulab.lab');

Route::prefix('quizzes')->name('quizzes.')->group(function () {
    Route::get('/', [QuizController::class, 'index'])->name('index');
    Route::get('/{quiz}', [QuizController::class, 'show'])->name('show');
    Route::post('/{quiz}/submit', [QuizController::class, 'submit'])->name('submit');
});

Route::post('/ai-tutor/chat', [AiTutorController::class, 'chat'])
    ->middleware('throttle:30,1')
    ->name('ai-tutor.chat');

Route::prefix('mentor-call')->name('mentor-call.')->group(function () {
    Route::get('/', [MentorCallController::class, 'index'])->name('index');
    Route::get('/pending', [MentorCallController::class, 'pending'])->name('pending');
    Route::post('/rooms', [MentorCallController::class, 'store'])->name('store');
    Route::get('/rooms/{roomCode}', [MentorCallController::class, 'show'])->name('show');
    Route::post('/rooms/{roomCode}/signal', [MentorCallController::class, 'signal'])->name('signal');
    Route::post('/rooms/{roomCode}/end', [MentorCallController::class, 'end'])->name('end');
});

Route::prefix('jitsi-calls')->name('jitsi-calls.')->group(function () {
    Route::post('/', [JitsiCallController::class, 'store'])->name('store');
    Route::get('/{call}/status', [JitsiCallController::class, 'status'])->name('status');
    Route::post('/{call}/cancel', [JitsiCallController::class, 'cancel'])->name('cancel');
    Route::post('/{call}/end', [JitsiCallController::class, 'end'])->name('end');
});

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

            Route::prefix('jitsi')->name('jitsi.')->group(function () {
                Route::get('/', [AdminJitsiCallController::class, 'index'])->name('index');
                Route::get('/pending', [AdminJitsiCallController::class, 'pending'])->name('pending');
                Route::post('/{call}/accept', [AdminJitsiCallController::class, 'accept'])->name('accept');
                Route::post('/{call}/reject', [AdminJitsiCallController::class, 'reject'])->name('reject');
                Route::post('/{call}/ignore', [AdminJitsiCallController::class, 'ignore'])->name('ignore');
                Route::post('/{call}/end', [AdminJitsiCallController::class, 'end'])->name('end');
                Route::get('/{call}/room', [AdminJitsiCallController::class, 'room'])->name('room');
            });
        });

    Route::prefix('student')
        ->name('student.')
        ->middleware('role:student')
        ->group(function () {
            Route::get('/dashboard', StudentDashboardController::class)->name('dashboard');
        });
});
