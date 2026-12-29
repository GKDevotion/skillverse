<?php

use App\Http\Controllers\LearningSessionQualityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-quality-reviews')
    ->name('sv.p605.')
    ->group(function () {
        Route::get('/', [LearningSessionQualityReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionQualityReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionQualityReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningSessionQualityReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningSessionQualityReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningSessionQualityReviewController::class, 'destroy'])->name('destroy');
    });
