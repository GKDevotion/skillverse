<?php

use App\Http\Controllers\LearnerPeerLearningContributionReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-peer-learning-contribution-reviews')
    ->name('sv.p749.')
    ->group(function () {
        Route::get('/', [LearnerPeerLearningContributionReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPeerLearningContributionReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerPeerLearningContributionReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerPeerLearningContributionReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerPeerLearningContributionReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerPeerLearningContributionReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerPeerLearningContributionReviewsController::class, 'destroy'])->name('destroy');
    });
