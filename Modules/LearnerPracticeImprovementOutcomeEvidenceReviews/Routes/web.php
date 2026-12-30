<?php

use App\Http\Controllers\LearnerPracticeImprovementOutcomeEvidenceReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->prefix('learner-practice-improvement-outcome-evidence-reviews')->name('learner-practice-improvement-outcome-evidence-reviews.')->group(function () {
    Route::get('/', [LearnerPracticeImprovementOutcomeEvidenceReviewsController::class,'index'])->name('index');
    Route::get('/create', [LearnerPracticeImprovementOutcomeEvidenceReviewsController::class,'create'])->name('create');
    Route::post('/', [LearnerPracticeImprovementOutcomeEvidenceReviewsController::class,'store'])->name('store');
    Route::get('/{record}', [LearnerPracticeImprovementOutcomeEvidenceReviewsController::class,'show'])->name('show');
});
