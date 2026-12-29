<?php

use App\Http\Controllers\LearningResourceKnowledgeApplicationReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-knowledge-application-reviews')
    ->name('sv.p758.')
    ->group(function () {
        Route::get('/', [LearningResourceKnowledgeApplicationReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceKnowledgeApplicationReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceKnowledgeApplicationReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningResourceKnowledgeApplicationReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningResourceKnowledgeApplicationReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningResourceKnowledgeApplicationReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningResourceKnowledgeApplicationReviewsController::class, 'destroy'])->name('destroy');
    });
