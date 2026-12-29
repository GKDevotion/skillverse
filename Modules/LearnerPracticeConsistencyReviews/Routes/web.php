<?php

use App\Http\Controllers\LearnerPracticeConsistencyReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-practice-consistency-reviews')
    ->name('sv.p589.')
    ->group(function () {
        Route::get('/', [LearnerPracticeConsistencyReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPracticeConsistencyReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerPracticeConsistencyReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerPracticeConsistencyReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerPracticeConsistencyReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerPracticeConsistencyReviewController::class, 'destroy'])->name('destroy');
    });
