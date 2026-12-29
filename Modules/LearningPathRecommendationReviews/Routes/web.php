<?php

use App\Http\Controllers\LearningPathRecommendationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-path-recommendation-reviews')
    ->name('sv.p488.')
    ->group(function () {
        Route::get('/', [LearningPathRecommendationReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningPathRecommendationReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningPathRecommendationReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningPathRecommendationReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningPathRecommendationReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningPathRecommendationReviewController::class, 'destroy'])->name('destroy');
    });
