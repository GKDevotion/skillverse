<?php

use App\Http\Controllers\LearningActivityCriticalReflectionDevelopmentReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-critical-reflection-development-reviews')
    ->name('learning-activity-critical-reflection-development-reviews.')
    ->group(function () {
        Route::get('/', [LearningActivityCriticalReflectionDevelopmentReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityCriticalReflectionDevelopmentReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityCriticalReflectionDevelopmentReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningActivityCriticalReflectionDevelopmentReviewController::class, 'show'])->name('show');
    });
