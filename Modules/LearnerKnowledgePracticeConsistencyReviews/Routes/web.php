<?php

use App\Http\Controllers\LearnerKnowledgePracticeConsistencyReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-knowledge-practice-consistency-reviews')
    ->name('sv.p764.')
    ->group(function () {
        Route::get('/', [LearnerKnowledgePracticeConsistencyReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerKnowledgePracticeConsistencyReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerKnowledgePracticeConsistencyReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerKnowledgePracticeConsistencyReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerKnowledgePracticeConsistencyReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerKnowledgePracticeConsistencyReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerKnowledgePracticeConsistencyReviewsController::class, 'destroy'])->name('destroy');
    });
