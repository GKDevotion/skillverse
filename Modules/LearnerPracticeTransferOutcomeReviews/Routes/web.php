<?php

use App\Http\Controllers\LearnerPracticeTransferOutcomeReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-practice-transfer-outcome-reviews')
    ->name('sv.p679.')
    ->group(function () {
        Route::get('/', [LearnerPracticeTransferOutcomeReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPracticeTransferOutcomeReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerPracticeTransferOutcomeReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerPracticeTransferOutcomeReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerPracticeTransferOutcomeReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerPracticeTransferOutcomeReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerPracticeTransferOutcomeReviewController::class, 'destroy'])->name('destroy');
    });
