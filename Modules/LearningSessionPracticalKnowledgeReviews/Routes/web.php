<?php

use App\Http\Controllers\LearningSessionPracticalKnowledgeReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-practical-knowledge-reviews')
    ->name('sv.p755.')
    ->group(function () {
        Route::get('/', [LearningSessionPracticalKnowledgeReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionPracticalKnowledgeReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionPracticalKnowledgeReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningSessionPracticalKnowledgeReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningSessionPracticalKnowledgeReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningSessionPracticalKnowledgeReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningSessionPracticalKnowledgeReviewsController::class, 'destroy'])->name('destroy');
    });
