<?php

use App\Http\Controllers\LearningActivityCriticalReflectionDevelopmentReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-activity-critical-reflection-development-reviews')->name('learning-activity-critical-reflection-development-reviews.')->group(function () {
    Route::get('/', [LearningActivityCriticalReflectionDevelopmentReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearningActivityCriticalReflectionDevelopmentReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearningActivityCriticalReflectionDevelopmentReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningActivityCriticalReflectionDevelopmentReviewsController::class, 'show'])->name('show');
});
