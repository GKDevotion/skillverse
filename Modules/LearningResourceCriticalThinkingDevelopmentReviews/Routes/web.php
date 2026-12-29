<?php

use App\Http\Controllers\LearningResourceCriticalThinkingDevelopmentReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-resource-critical-thinking-development-reviews')->name('learning-resource-critical-thinking-development-reviews.')->group(function () {
    Route::get('/', [LearningResourceCriticalThinkingDevelopmentReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearningResourceCriticalThinkingDevelopmentReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearningResourceCriticalThinkingDevelopmentReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningResourceCriticalThinkingDevelopmentReviewsController::class, 'show'])->name('show');
});
