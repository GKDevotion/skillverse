<?php

use App\Http\Controllers\LearnerPracticeOutcomeReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-practice-outcome-reviews')
    ->name('sv.p659.')
    ->group(function () {
        Route::get('/', [LearnerPracticeOutcomeReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPracticeOutcomeReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerPracticeOutcomeReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerPracticeOutcomeReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerPracticeOutcomeReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerPracticeOutcomeReviewsController::class, 'destroy'])->name('destroy');
    });
