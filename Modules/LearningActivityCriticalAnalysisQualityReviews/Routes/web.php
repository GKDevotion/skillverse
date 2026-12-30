<?php

use App\Http\Controllers\LearningActivityCriticalAnalysisQualityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-critical-analysis-quality-reviews')
    ->name('learning-activity-critical-analysis-quality-reviews.')
    ->group(function () {
        Route::get('/', [LearningActivityCriticalAnalysisQualityReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityCriticalAnalysisQualityReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityCriticalAnalysisQualityReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningActivityCriticalAnalysisQualityReviewController::class, 'show'])->name('show');
    });
