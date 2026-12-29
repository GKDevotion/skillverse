<?php

use App\Http\Controllers\LearningResourcePracticalAccessibilityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-practical-accessibility-reviews')
    ->name('sv.p688.')
    ->group(function () {
        Route::get('/', [LearningResourcePracticalAccessibilityReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourcePracticalAccessibilityReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningResourcePracticalAccessibilityReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningResourcePracticalAccessibilityReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningResourcePracticalAccessibilityReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningResourcePracticalAccessibilityReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningResourcePracticalAccessibilityReviewController::class, 'destroy'])->name('destroy');
    });
