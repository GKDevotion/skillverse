<?php

use App\Http\Controllers\LearnerPracticeCompetencyGrowthEvidenceReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-practice-competency-growth-evidence-reviews')
    ->name('learner-practice-competency-growth-evidence-reviews.')
    ->group(function () {
        Route::get('/', [LearnerPracticeCompetencyGrowthEvidenceReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPracticeCompetencyGrowthEvidenceReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerPracticeCompetencyGrowthEvidenceReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerPracticeCompetencyGrowthEvidenceReviewController::class, 'show'])->name('show');
    });
