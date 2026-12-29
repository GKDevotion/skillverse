<?php

use App\Http\Controllers\LearnerKnowledgePracticeReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-knowledge-practice-reviews')->name('sv.p569.')->group(function () {
    Route::get('/', [LearnerKnowledgePracticeReviewController::class, 'index'])->name('index');
    Route::get('/create', [LearnerKnowledgePracticeReviewController::class, 'create'])->name('create');
    Route::post('/', [LearnerKnowledgePracticeReviewController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearnerKnowledgePracticeReviewController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerKnowledgePracticeReviewController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerKnowledgePracticeReviewController::class, 'destroy'])->name('destroy');
});
