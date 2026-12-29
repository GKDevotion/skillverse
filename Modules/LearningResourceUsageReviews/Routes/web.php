<?php

use App\Http\Controllers\LearningResourceUsageReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-usage-reviews')
    ->name('sv.p518.')
    ->group(function () {
        Route::get('/', [LearningResourceUsageReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceUsageReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceUsageReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningResourceUsageReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningResourceUsageReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningResourceUsageReviewController::class, 'destroy'])->name('destroy');
    });
