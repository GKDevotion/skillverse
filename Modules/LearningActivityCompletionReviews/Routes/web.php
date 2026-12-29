<?php

use App\Http\Controllers\LearningActivityCompletionReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-completion-reviews')
    ->name('sv.p578.')
    ->group(function () {
        Route::get('/', [LearningActivityCompletionReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityCompletionReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityCompletionReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningActivityCompletionReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningActivityCompletionReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningActivityCompletionReviewController::class, 'destroy'])->name('destroy');
    });
