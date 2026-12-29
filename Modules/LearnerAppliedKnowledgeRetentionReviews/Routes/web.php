<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerAppliedKnowledgeRetentionReviewsController;

Route::middleware(['web', 'auth'])->prefix('learner-applied-knowledge-retention-reviews')->name('sv.p706.')->group(function () {
    Route::get('/', [LearnerAppliedKnowledgeRetentionReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerAppliedKnowledgeRetentionReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerAppliedKnowledgeRetentionReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerAppliedKnowledgeRetentionReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerAppliedKnowledgeRetentionReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerAppliedKnowledgeRetentionReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerAppliedKnowledgeRetentionReviewsController::class, 'destroy'])->name('destroy');
});
