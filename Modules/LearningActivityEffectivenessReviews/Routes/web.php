<?php

use App\Http\Controllers\LearningActivityEffectivenessReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-effectiveness-reviews')
    ->name('sv.p531.')
    ->group(function () {
        Route::get('/', [LearningActivityEffectivenessReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityEffectivenessReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityEffectivenessReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningActivityEffectivenessReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningActivityEffectivenessReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningActivityEffectivenessReviewController::class, 'destroy'])->name('destroy');
    });
