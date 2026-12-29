<?php

use App\Http\Controllers\LearnerPracticeReadinessReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-practice-readiness-reviews')->name('sv.p609.')->group(function () {
    Route::get('/', [LearnerPracticeReadinessReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerPracticeReadinessReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerPracticeReadinessReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerPracticeReadinessReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerPracticeReadinessReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerPracticeReadinessReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerPracticeReadinessReviewsController::class, 'destroy'])->name('destroy');
});
