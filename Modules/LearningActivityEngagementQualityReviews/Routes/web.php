<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningActivityEngagementQualityReviewsController;

Route::middleware(['web', 'auth'])->prefix('learning-activity-engagement-quality-reviews')->name('sv.p712.')->group(function () {
    Route::get('/', [LearningActivityEngagementQualityReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearningActivityEngagementQualityReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearningActivityEngagementQualityReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningActivityEngagementQualityReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearningActivityEngagementQualityReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningActivityEngagementQualityReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningActivityEngagementQualityReviewsController::class, 'destroy'])->name('destroy');
});
