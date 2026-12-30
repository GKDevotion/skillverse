<?php

use App\Http\Controllers\LearningResourceResearchLiteracyReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-research-literacy-reviews')
    ->name('learning-resource-research-literacy-reviews.')
    ->group(function () {
        Route::get('/', [LearningResourceResearchLiteracyReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceResearchLiteracyReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceResearchLiteracyReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningResourceResearchLiteracyReviewController::class, 'show'])->name('show');
    });
