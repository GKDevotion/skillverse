<?php

use App\Http\Controllers\LearnerCrossContextKnowledgeApplicationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-cross-context-knowledge-application-reviews')
    ->name('learner-cross-context-knowledge-application-reviews.')
    ->group(function () {
        Route::get('/', [LearnerCrossContextKnowledgeApplicationReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerCrossContextKnowledgeApplicationReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerCrossContextKnowledgeApplicationReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerCrossContextKnowledgeApplicationReviewController::class, 'show'])->name('show');
    });
