<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerKnowledgeRetrievalEffectivenessReviewsController;

Route::middleware(['web', 'auth'])->prefix('learner-knowledge-retrieval-effectiveness-reviews')->name('sv.p726.')->group(function () {
    Route::get('/', [LearnerKnowledgeRetrievalEffectivenessReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerKnowledgeRetrievalEffectivenessReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerKnowledgeRetrievalEffectivenessReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerKnowledgeRetrievalEffectivenessReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerKnowledgeRetrievalEffectivenessReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerKnowledgeRetrievalEffectivenessReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerKnowledgeRetrievalEffectivenessReviewsController::class, 'destroy'])->name('destroy');
});
