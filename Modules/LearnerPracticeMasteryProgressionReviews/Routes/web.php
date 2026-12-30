<?php

use App\Http\Controllers\LearnerPracticeMasteryProgressionReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-practice-mastery-progression-reviews')
    ->name('learner-practice-mastery-progression-reviews.')
    ->group(function () {
        Route::get('/', [LearnerPracticeMasteryProgressionReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPracticeMasteryProgressionReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerPracticeMasteryProgressionReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerPracticeMasteryProgressionReviewController::class, 'show'])->name('show');
    });
