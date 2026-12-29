<?php

use App\Http\Controllers\LearnerPracticeReflectionReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-practice-reflection-reviews')
    ->name('sv.p639.')
    ->group(function () {
        Route::get('/', [LearnerPracticeReflectionReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPracticeReflectionReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerPracticeReflectionReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerPracticeReflectionReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerPracticeReflectionReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerPracticeReflectionReviewsController::class, 'destroy'])->name('destroy');
    });
