<?php

use App\Http\Controllers\LearningSessionEffectivenessReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-effectiveness-reviews')
    ->name('sv.p595.')
    ->group(function () {
        Route::get('/', [LearningSessionEffectivenessReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionEffectivenessReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionEffectivenessReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningSessionEffectivenessReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningSessionEffectivenessReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningSessionEffectivenessReviewController::class, 'destroy'])->name('destroy');
    });
