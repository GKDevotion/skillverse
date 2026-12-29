<?php

use App\Http\Controllers\LearnerPracticeProgressReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-practice-progress-reviews')
    ->name('sv.p599.')
    ->group(function () {
        Route::get('/', [LearnerPracticeProgressReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPracticeProgressReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerPracticeProgressReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerPracticeProgressReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerPracticeProgressReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerPracticeProgressReviewController::class, 'destroy'])->name('destroy');
    });
