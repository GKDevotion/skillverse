<?php

use App\Http\Controllers\LearnerLearningGoalReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-learning-goal-reviews')
    ->name('sv.p545.')
    ->group(function () {
        Route::get('/', [LearnerLearningGoalReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerLearningGoalReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerLearningGoalReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerLearningGoalReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerLearningGoalReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerLearningGoalReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerLearningGoalReviewsController::class, 'destroy'])->name('destroy');
    });
