<?php

use App\Http\Controllers\LearnerKnowledgeConnectionReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-knowledge-connection-reviews')
    ->name('sv.p681.')
    ->group(function () {
        Route::get('/', [LearnerKnowledgeConnectionReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerKnowledgeConnectionReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerKnowledgeConnectionReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerKnowledgeConnectionReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerKnowledgeConnectionReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerKnowledgeConnectionReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerKnowledgeConnectionReviewController::class, 'destroy'])->name('destroy');
    });
