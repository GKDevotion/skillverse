<?php

use App\Http\Controllers\LearnerLearningMotivationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-learning-motivation-reviews')->name('sv.p571.')->group(function () {
    Route::get('/', [LearnerLearningMotivationReviewController::class, 'index'])->name('index');
    Route::get('/create', [LearnerLearningMotivationReviewController::class, 'create'])->name('create');
    Route::post('/', [LearnerLearningMotivationReviewController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearnerLearningMotivationReviewController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerLearningMotivationReviewController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerLearningMotivationReviewController::class, 'destroy'])->name('destroy');
});
