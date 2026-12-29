<?php

use App\Http\Controllers\LearnerConceptApplicationConfidenceReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-concept-application-confidence-reviews')
    ->name('sv.p766.')
    ->group(function () {
        Route::get('/', [LearnerConceptApplicationConfidenceReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerConceptApplicationConfidenceReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerConceptApplicationConfidenceReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerConceptApplicationConfidenceReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerConceptApplicationConfidenceReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerConceptApplicationConfidenceReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerConceptApplicationConfidenceReviewsController::class, 'destroy'])->name('destroy');
    });
