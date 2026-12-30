<?php

use App\Http\Controllers\LearningSessionSustainedWorkplacePerformanceReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-sustained-workplace-performance-reviews')
    ->name('learning-session-sustained-workplace-performance-reviews.')
    ->group(function () {
        Route::get('/', [LearningSessionSustainedWorkplacePerformanceReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionSustainedWorkplacePerformanceReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionSustainedWorkplacePerformanceReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningSessionSustainedWorkplacePerformanceReviewController::class, 'show'])->name('show');
    });
