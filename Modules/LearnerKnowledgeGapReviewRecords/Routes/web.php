<?php

use App\Http\Controllers\LearnerKnowledgeGapReviewRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-knowledge-gap-review-records')->name('sv.p499.')->group(function () {
    Route::get('/', [LearnerKnowledgeGapReviewRecordController::class, 'index'])->name('index');
    Route::get('/create', [LearnerKnowledgeGapReviewRecordController::class, 'create'])->name('create');
    Route::post('/', [LearnerKnowledgeGapReviewRecordController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearnerKnowledgeGapReviewRecordController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerKnowledgeGapReviewRecordController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerKnowledgeGapReviewRecordController::class, 'destroy'])->name('destroy');
});
