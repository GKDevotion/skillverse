<?php

use App\Http\Controllers\LearnerIndependentLearningProgressReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-independent-learning-progress-reviews')
    ->name('sv.p751.')
    ->group(function () {
        Route::get('/', [LearnerIndependentLearningProgressReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerIndependentLearningProgressReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerIndependentLearningProgressReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerIndependentLearningProgressReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerIndependentLearningProgressReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerIndependentLearningProgressReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerIndependentLearningProgressReviewsController::class, 'destroy'])->name('destroy');
    });
