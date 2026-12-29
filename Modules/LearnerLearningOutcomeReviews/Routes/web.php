<?php

use App\Http\Controllers\LearnerLearningOutcomeReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-learning-outcome-reviews')
    ->name('sv.p586.')
    ->group(function () {
        Route::get('/', [LearnerLearningOutcomeReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerLearningOutcomeReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerLearningOutcomeReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerLearningOutcomeReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerLearningOutcomeReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerLearningOutcomeReviewController::class, 'destroy'])->name('destroy');
    });
