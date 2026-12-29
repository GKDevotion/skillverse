<?php

use App\Http\Controllers\LearnerLearningTransferReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-learning-transfer-reviews')
    ->name('sv.p636.')
    ->group(function () {
        Route::get('/', [LearnerLearningTransferReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerLearningTransferReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerLearningTransferReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerLearningTransferReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerLearningTransferReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerLearningTransferReviewsController::class, 'destroy'])->name('destroy');
    });
