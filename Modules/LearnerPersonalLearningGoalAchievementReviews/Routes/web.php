<?php

use App\Http\Controllers\LearnerPersonalLearningGoalAchievementReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-personal-learning-goal-achievement-reviews')
    ->name('sv.p761.')
    ->group(function () {
        Route::get('/', [LearnerPersonalLearningGoalAchievementReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPersonalLearningGoalAchievementReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerPersonalLearningGoalAchievementReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerPersonalLearningGoalAchievementReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerPersonalLearningGoalAchievementReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerPersonalLearningGoalAchievementReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerPersonalLearningGoalAchievementReviewsController::class, 'destroy'])->name('destroy');
    });
