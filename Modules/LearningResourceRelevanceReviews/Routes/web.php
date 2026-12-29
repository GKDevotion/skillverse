<?php

use App\Http\Controllers\LearningResourceRelevanceReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-relevance-reviews')
    ->name('sv.p544.')
    ->group(function () {
        Route::get('/', [LearningResourceRelevanceReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceRelevanceReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceRelevanceReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningResourceRelevanceReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningResourceRelevanceReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningResourceRelevanceReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningResourceRelevanceReviewsController::class, 'destroy'])->name('destroy');
    });
