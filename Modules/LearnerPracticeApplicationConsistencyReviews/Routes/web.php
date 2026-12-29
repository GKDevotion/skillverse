<?php

use App\Http\Controllers\LearnerPracticeApplicationConsistencyReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-practice-application-consistency-reviews')
    ->name('sv.p774.')
    ->group(function () {
        Route::get('/', [LearnerPracticeApplicationConsistencyReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPracticeApplicationConsistencyReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerPracticeApplicationConsistencyReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerPracticeApplicationConsistencyReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerPracticeApplicationConsistencyReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerPracticeApplicationConsistencyReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerPracticeApplicationConsistencyReviewsController::class, 'destroy'])->name('destroy');
    });
