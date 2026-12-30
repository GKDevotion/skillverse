<?php

use App\Http\Controllers\LearnerPracticeCompetencyGrowthEvidenceReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-practice-competency-growth-evidence-reviews')->name('learner-practice-competency-growth-evidence-reviews.')->group(function () {
    Route::get('/', [LearnerPracticeCompetencyGrowthEvidenceReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerPracticeCompetencyGrowthEvidenceReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerPracticeCompetencyGrowthEvidenceReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerPracticeCompetencyGrowthEvidenceReviewsController::class, 'show'])->name('show');
});
