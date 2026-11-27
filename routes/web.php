<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecruitmentPeriodController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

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

require __DIR__.'/auth.php';
