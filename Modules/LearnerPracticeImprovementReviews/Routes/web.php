<?php

use App\Http\Controllers\LearnerPracticeImprovementReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-practice-improvement-reviews')
    ->name('sv.p649.')
    ->group(function () {
        Route::get('/', [LearnerPracticeImprovementReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPracticeImprovementReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerPracticeImprovementReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerPracticeImprovementReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerPracticeImprovementReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerPracticeImprovementReviewsController::class, 'destroy'])->name('destroy');
    });
