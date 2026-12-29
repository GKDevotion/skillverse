<?php

use App\Http\Controllers\LearnerKnowledgeApplicationReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-knowledge-application-reviews')
    ->name('sv.p536.')
    ->group(function () {
        Route::get('/', [LearnerKnowledgeApplicationReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerKnowledgeApplicationReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerKnowledgeApplicationReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerKnowledgeApplicationReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerKnowledgeApplicationReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerKnowledgeApplicationReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerKnowledgeApplicationReviewsController::class, 'destroy'])->name('destroy');
    });
