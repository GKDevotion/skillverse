<?php

use App\Http\Controllers\LearningActivityEngagementAccessibilityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-engagement-accessibility-reviews')
    ->name('sv.p672.')
    ->group(function () {
        Route::get('/', [LearningActivityEngagementAccessibilityReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityEngagementAccessibilityReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityEngagementAccessibilityReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningActivityEngagementAccessibilityReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningActivityEngagementAccessibilityReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningActivityEngagementAccessibilityReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningActivityEngagementAccessibilityReviewController::class, 'destroy'])->name('destroy');
    });
