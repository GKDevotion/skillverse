<?php

use App\Http\Controllers\LearnerPracticeCompetencyDemonstrationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-practice-competency-demonstration-reviews')
    ->name('learner-practice-competency-demonstration-reviews.')
    ->group(function () {
        Route::get('/', [LearnerPracticeCompetencyDemonstrationReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPracticeCompetencyDemonstrationReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerPracticeCompetencyDemonstrationReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerPracticeCompetencyDemonstrationReviewController::class, 'show'])->name('show');
    });
