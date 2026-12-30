<?php

use App\Http\Controllers\LearnerKnowledgeTransferApplicationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-knowledge-transfer-application-reviews')
    ->name('learner-knowledge-transfer-application-reviews.')
    ->group(function () {
        Route::get('/', [LearnerKnowledgeTransferApplicationReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerKnowledgeTransferApplicationReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerKnowledgeTransferApplicationReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerKnowledgeTransferApplicationReviewController::class, 'show'])->name('show');
    });
