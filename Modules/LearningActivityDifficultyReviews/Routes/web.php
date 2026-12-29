<?php

use App\Http\Controllers\LearningActivityDifficultyReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-activity-difficulty-reviews')->name('sv.p568.')->group(function () {
    Route::get('/', [LearningActivityDifficultyReviewController::class, 'index'])->name('index');
    Route::get('/create', [LearningActivityDifficultyReviewController::class, 'create'])->name('create');
    Route::post('/', [LearningActivityDifficultyReviewController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearningActivityDifficultyReviewController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningActivityDifficultyReviewController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningActivityDifficultyReviewController::class, 'destroy'])->name('destroy');
});
