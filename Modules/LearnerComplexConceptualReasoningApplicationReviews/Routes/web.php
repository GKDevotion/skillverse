<?php

use App\Http\Controllers\LearnerComplexConceptualReasoningApplicationReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-complex-conceptual-reasoning-application-reviews')->name('learner-complex-conceptual-reasoning-application-reviews.')->group(function () {
    Route::get('/', [LearnerComplexConceptualReasoningApplicationReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerComplexConceptualReasoningApplicationReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerComplexConceptualReasoningApplicationReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerComplexConceptualReasoningApplicationReviewsController::class, 'show'])->name('show');
});
