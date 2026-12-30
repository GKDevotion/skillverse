<?php

use App\Http\Controllers\LearnerKnowledgeApplicationRetentionReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-knowledge-application-retention-reviews')
    ->name('learner-knowledge-application-retention-reviews.')
    ->group(function () {
        Route::get('/', [LearnerKnowledgeApplicationRetentionReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerKnowledgeApplicationRetentionReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerKnowledgeApplicationRetentionReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerKnowledgeApplicationRetentionReviewController::class, 'show'])->name('show');
    });
