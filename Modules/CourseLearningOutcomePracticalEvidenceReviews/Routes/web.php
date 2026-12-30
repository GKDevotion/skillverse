<?php

use App\Http\Controllers\CourseLearningOutcomePracticalEvidenceReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-learning-outcome-practical-evidence-reviews')->name('course-learning-outcome-practical-evidence-reviews.')->group(function () {
    Route::get('/', [CourseLearningOutcomePracticalEvidenceReviewsController::class, 'index'])->name('index');
    Route::get('/create', [CourseLearningOutcomePracticalEvidenceReviewsController::class, 'create'])->name('create');
    Route::post('/', [CourseLearningOutcomePracticalEvidenceReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseLearningOutcomePracticalEvidenceReviewsController::class, 'show'])->name('show');
});
