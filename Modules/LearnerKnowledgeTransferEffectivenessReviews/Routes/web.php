<?php

use App\Http\Controllers\LearnerKnowledgeTransferEffectivenessReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-knowledge-transfer-effectiveness-reviews')
    ->name('sv.p651.')
    ->group(function () {
        Route::get('/', [LearnerKnowledgeTransferEffectivenessReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerKnowledgeTransferEffectivenessReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerKnowledgeTransferEffectivenessReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerKnowledgeTransferEffectivenessReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerKnowledgeTransferEffectivenessReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerKnowledgeTransferEffectivenessReviewsController::class, 'destroy'])->name('destroy');
    });
