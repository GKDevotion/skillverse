<?php

use App\Http\Controllers\LearnerKnowledgeTransferReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-knowledge-transfer-reviews')->name('sv.p611.')->group(function () {
    Route::get('/', [LearnerKnowledgeTransferReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerKnowledgeTransferReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerKnowledgeTransferReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerKnowledgeTransferReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerKnowledgeTransferReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerKnowledgeTransferReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerKnowledgeTransferReviewsController::class, 'destroy'])->name('destroy');
});
