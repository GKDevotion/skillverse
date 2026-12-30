<?php

use App\Http\Controllers\LearnerPeerKnowledgeExchangeContributionReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-peer-knowledge-exchange-contribution-reviews')->name('learner-peer-knowledge-exchange-contribution-reviews.')->group(function () {
    Route::get('/', [LearnerPeerKnowledgeExchangeContributionReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerPeerKnowledgeExchangeContributionReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerPeerKnowledgeExchangeContributionReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerPeerKnowledgeExchangeContributionReviewsController::class, 'show'])->name('show');
});
