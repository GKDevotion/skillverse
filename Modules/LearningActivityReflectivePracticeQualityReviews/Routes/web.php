<?php

use App\Http\Controllers\LearningActivityReflectivePracticeQualityReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-activity-reflective-practice-quality-reviews')->name('learning-activity-reflective-practice-quality-reviews.')->group(function () {
    Route::get('/', [LearningActivityReflectivePracticeQualityReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearningActivityReflectivePracticeQualityReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearningActivityReflectivePracticeQualityReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningActivityReflectivePracticeQualityReviewsController::class, 'show'])->name('show');
});
