<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecruitmentPeriodController;
use App\Http\Controllers\SelectionController;
use App\Http\Controllers\TeachingClassController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:koordinator,panitia'])->group(function () {
    Route::get('/periods', [RecruitmentPeriodController::class, 'index'])->name('periods.index');
    Route::post('/periods', [RecruitmentPeriodController::class, 'store'])->name('periods.store');
    Route::patch('/periods/{period}/status', [RecruitmentPeriodController::class, 'updateStatus'])->name('periods.status');
    Route::post('/periods/{period}/quotas', [RecruitmentPeriodController::class, 'storeQuota'])->name('quotas.store');
    Route::patch('/quotas/{quota}', [RecruitmentPeriodController::class, 'updateQuota'])->name('quotas.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/applications', [ApplicationController::class, 'index'])
        ->middleware('role:calon_asisten,koordinator,panitia')
        ->name('applications.index');
    Route::post('/applications', [ApplicationController::class, 'store'])
        ->middleware('role:calon_asisten')
        ->name('applications.store');

    Route::middleware('role:koordinator,panitia')->group(function () {
        Route::patch('/applications/{application}/verify-admin', [ApplicationController::class, 'verifyAdmin'])
            ->name('applications.verify-admin');
        Route::patch('/applications/{application}/hardcopy', [ApplicationController::class, 'toggleHardcopy'])
            ->name('applications.hardcopy');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/selection', [SelectionController::class, 'index'])
        ->middleware('role:calon_asisten,koordinator,panitia')
        ->name('selection.index');
    Route::post('/assessments/{assessment}/confirm', [SelectionController::class, 'confirmAcceptance'])
        ->middleware('role:calon_asisten')
        ->name('assessments.confirm');

    Route::middleware('role:koordinator,panitia')->group(function () {
        Route::post('/test-schedules', [SelectionController::class, 'storeSchedule'])
            ->name('test-schedules.store');
        Route::put('/applications/{application}/assessment', [SelectionController::class, 'saveAssessment'])
            ->name('assessments.save');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/classes', [TeachingClassController::class, 'index'])
        ->middleware('role:calon_asisten,koordinator,panitia')
        ->name('classes.index');

    Route::middleware('role:calon_asisten')->group(function () {
        Route::post('/classes/{teachingClass}/select', [TeachingClassController::class, 'selectClass'])
            ->name('classes.select');
        Route::patch('/class-assignments/{assignment}/cancel', [TeachingClassController::class, 'cancelClass'])
            ->name('class-assignments.cancel');
    });

    Route::middleware('role:koordinator,panitia')->group(function () {
        Route::post('/classes', [TeachingClassController::class, 'store'])
            ->name('classes.store');
    });
});

require __DIR__.'/auth.php';
