<?php

use App\Http\Controllers\LearnerLearningTransferConfidenceReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-learning-transfer-confidence-reviews')
    ->name('sv.p666.')
    ->group(function () {
        Route::get('/', [LearnerLearningTransferConfidenceReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerLearningTransferConfidenceReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerLearningTransferConfidenceReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerLearningTransferConfidenceReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerLearningTransferConfidenceReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerLearningTransferConfidenceReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerLearningTransferConfidenceReviewController::class, 'destroy'])->name('destroy');
    });
