<?php

use App\Http\Controllers\LearnerKnowledgeSynthesisReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-knowledge-synthesis-reviews')
    ->name('sv.p671.')
    ->group(function () {
        Route::get('/', [LearnerKnowledgeSynthesisReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerKnowledgeSynthesisReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerKnowledgeSynthesisReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerKnowledgeSynthesisReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerKnowledgeSynthesisReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerKnowledgeSynthesisReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerKnowledgeSynthesisReviewController::class, 'destroy'])->name('destroy');
    });
