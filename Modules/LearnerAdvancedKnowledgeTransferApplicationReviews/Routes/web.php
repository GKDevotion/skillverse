<?php

use App\Http\Controllers\LearnerAdvancedKnowledgeTransferApplicationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-advanced-knowledge-transfer-application-reviews')
    ->name('learner-advanced-knowledge-transfer-application-reviews.')
    ->group(function () {
        Route::get('/', [LearnerAdvancedKnowledgeTransferApplicationReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerAdvancedKnowledgeTransferApplicationReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerAdvancedKnowledgeTransferApplicationReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerAdvancedKnowledgeTransferApplicationReviewController::class, 'show'])->name('show');
    });
