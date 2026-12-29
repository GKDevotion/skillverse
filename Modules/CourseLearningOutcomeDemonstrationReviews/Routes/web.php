<?php

use App\Http\Controllers\CourseLearningOutcomeDemonstrationReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-learning-outcome-demonstration-reviews')->name('course-learning-outcome-demonstration-reviews.')->group(function () {
    Route::get('/', [CourseLearningOutcomeDemonstrationReviewsController::class, 'index'])->name('index');
    Route::get('/create', [CourseLearningOutcomeDemonstrationReviewsController::class, 'create'])->name('create');
    Route::post('/', [CourseLearningOutcomeDemonstrationReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseLearningOutcomeDemonstrationReviewsController::class, 'show'])->name('show');
});
