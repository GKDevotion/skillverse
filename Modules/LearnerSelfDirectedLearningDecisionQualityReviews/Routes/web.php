<?php

use App\Http\Controllers\LearnerSelfDirectedLearningDecisionQualityReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-self-directed-learning-decision-quality-reviews')->name('learner-self-directed-learning-decision-quality-reviews.')->group(function () {
    Route::get('/', [LearnerSelfDirectedLearningDecisionQualityReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerSelfDirectedLearningDecisionQualityReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerSelfDirectedLearningDecisionQualityReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerSelfDirectedLearningDecisionQualityReviewsController::class, 'show'])->name('show');
});
