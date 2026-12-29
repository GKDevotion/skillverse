<?php

use App\Http\Controllers\LearnerLearningTransferApplicationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-learning-transfer-application-reviews')
    ->name('sv.p676.')
    ->group(function () {
        Route::get('/', [LearnerLearningTransferApplicationReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerLearningTransferApplicationReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerLearningTransferApplicationReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerLearningTransferApplicationReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerLearningTransferApplicationReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerLearningTransferApplicationReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerLearningTransferApplicationReviewController::class, 'destroy'])->name('destroy');
    });
