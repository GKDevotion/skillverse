<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerPracticeCompetencyConfidenceReviewsController;

Route::middleware(['web', 'auth'])->prefix('learner-practice-competency-confidence-reviews')->name('sv.p719.')->group(function () {
    Route::get('/', [LearnerPracticeCompetencyConfidenceReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerPracticeCompetencyConfidenceReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerPracticeCompetencyConfidenceReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerPracticeCompetencyConfidenceReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerPracticeCompetencyConfidenceReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerPracticeCompetencyConfidenceReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerPracticeCompetencyConfidenceReviewsController::class, 'destroy'])->name('destroy');
});
