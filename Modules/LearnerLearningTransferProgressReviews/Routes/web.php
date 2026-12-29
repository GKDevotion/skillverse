<?php

use App\Http\Controllers\LearnerLearningTransferProgressReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-learning-transfer-progress-reviews')
    ->name('sv.p656.')
    ->group(function () {
        Route::get('/', [LearnerLearningTransferProgressReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerLearningTransferProgressReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerLearningTransferProgressReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerLearningTransferProgressReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerLearningTransferProgressReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerLearningTransferProgressReviewsController::class, 'destroy'])->name('destroy');
    });
