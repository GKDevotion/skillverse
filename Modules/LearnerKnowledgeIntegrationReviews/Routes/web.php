<?php

use App\Http\Controllers\LearnerKnowledgeIntegrationReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-knowledge-integration-reviews')
    ->name('sv.p661.')
    ->group(function () {
        Route::get('/', [LearnerKnowledgeIntegrationReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerKnowledgeIntegrationReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerKnowledgeIntegrationReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerKnowledgeIntegrationReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerKnowledgeIntegrationReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerKnowledgeIntegrationReviewsController::class, 'destroy'])->name('destroy');
    });
