<?php

use App\Http\Controllers\LearningGoalAchievementReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-goal-achievement-reviews')->name('sv.p504.')->group(function () {
    Route::get('/', [LearningGoalAchievementReviewController::class, 'index'])->name('index');
    Route::get('/create', [LearningGoalAchievementReviewController::class, 'create'])->name('create');
    Route::post('/', [LearningGoalAchievementReviewController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearningGoalAchievementReviewController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningGoalAchievementReviewController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningGoalAchievementReviewController::class, 'destroy'])->name('destroy');
});
