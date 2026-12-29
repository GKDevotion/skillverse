<?php

use App\Http\Controllers\LearningActivityRelevanceReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-relevance-reviews')
    ->name('sv.p592.')
    ->group(function () {
        Route::get('/', [LearningActivityRelevanceReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityRelevanceReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityRelevanceReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningActivityRelevanceReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningActivityRelevanceReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningActivityRelevanceReviewController::class, 'destroy'])->name('destroy');
    });
