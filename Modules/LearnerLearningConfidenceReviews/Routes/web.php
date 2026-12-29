<?php

use App\Http\Controllers\LearnerLearningConfidenceReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-learning-confidence-reviews')->name('sv.p566.')->group(function () {
    Route::get('/', [LearnerLearningConfidenceReviewController::class, 'index'])->name('index');
    Route::get('/create', [LearnerLearningConfidenceReviewController::class, 'create'])->name('create');
    Route::post('/', [LearnerLearningConfidenceReviewController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearnerLearningConfidenceReviewController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerLearningConfidenceReviewController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerLearningConfidenceReviewController::class, 'destroy'])->name('destroy');
});
