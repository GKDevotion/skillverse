<?php

use App\Http\Controllers\LearningSessionFeedbackReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-session-feedback-reviews')->name('sv.p484.')->group(function () {
    Route::get('/', [LearningSessionFeedbackReviewController::class, 'index'])->name('index');
    Route::get('/create', [LearningSessionFeedbackReviewController::class, 'create'])->name('create');
    Route::post('/', [LearningSessionFeedbackReviewController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearningSessionFeedbackReviewController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningSessionFeedbackReviewController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningSessionFeedbackReviewController::class, 'destroy'])->name('destroy');
});
