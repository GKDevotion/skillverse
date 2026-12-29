<?php

use App\Http\Controllers\LearningSessionFeedbackReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-feedback-reviews')
    ->name('sv.p645.')
    ->group(function () {
        Route::get('/', [LearningSessionFeedbackReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionFeedbackReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionFeedbackReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningSessionFeedbackReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningSessionFeedbackReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningSessionFeedbackReviewsController::class, 'destroy'])->name('destroy');
    });
