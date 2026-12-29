<?php

use App\Http\Controllers\LearnerLearningAdaptabilityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-learning-adaptability-reviews')
    ->name('sv.p576.')
    ->group(function () {
        Route::get('/', [LearnerLearningAdaptabilityReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerLearningAdaptabilityReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerLearningAdaptabilityReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerLearningAdaptabilityReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerLearningAdaptabilityReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerLearningAdaptabilityReviewController::class, 'destroy'])->name('destroy');
    });
