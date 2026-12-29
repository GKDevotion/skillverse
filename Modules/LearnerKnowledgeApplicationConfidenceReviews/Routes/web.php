<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerKnowledgeApplicationConfidenceReviewsController;

Route::middleware(['web', 'auth'])->prefix('learner-knowledge-application-confidence-reviews')->name('sv.p696.')->group(function () {
    Route::get('/', [LearnerKnowledgeApplicationConfidenceReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerKnowledgeApplicationConfidenceReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerKnowledgeApplicationConfidenceReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerKnowledgeApplicationConfidenceReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerKnowledgeApplicationConfidenceReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerKnowledgeApplicationConfidenceReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerKnowledgeApplicationConfidenceReviewsController::class, 'destroy'])->name('destroy');
});
