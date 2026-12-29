<?php

use App\Http\Controllers\LearnerLearningTransferEffectivenessReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-learning-transfer-effectiveness-reviews')
    ->name('sv.p646.')
    ->group(function () {
        Route::get('/', [LearnerLearningTransferEffectivenessReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerLearningTransferEffectivenessReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerLearningTransferEffectivenessReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerLearningTransferEffectivenessReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerLearningTransferEffectivenessReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerLearningTransferEffectivenessReviewsController::class, 'destroy'])->name('destroy');
    });
