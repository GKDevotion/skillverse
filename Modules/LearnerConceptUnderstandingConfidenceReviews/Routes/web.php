<?php

use App\Http\Controllers\LearnerConceptUnderstandingConfidenceReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-concept-understanding-confidence-reviews')
    ->name('sv.p756.')
    ->group(function () {
        Route::get('/', [LearnerConceptUnderstandingConfidenceReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerConceptUnderstandingConfidenceReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerConceptUnderstandingConfidenceReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerConceptUnderstandingConfidenceReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerConceptUnderstandingConfidenceReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerConceptUnderstandingConfidenceReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerConceptUnderstandingConfidenceReviewsController::class, 'destroy'])->name('destroy');
    });
