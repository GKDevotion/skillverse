<?php

use App\Http\Controllers\LearningObjectiveProgressReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-objective-progress-reviews')
    ->name('sv.p524.')
    ->group(function () {
        Route::get('/', [LearningObjectiveProgressReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningObjectiveProgressReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningObjectiveProgressReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningObjectiveProgressReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningObjectiveProgressReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningObjectiveProgressReviewController::class, 'destroy'])->name('destroy');
    });
