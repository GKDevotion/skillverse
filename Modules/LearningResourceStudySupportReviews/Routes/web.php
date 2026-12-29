<?php

use App\Http\Controllers\LearningResourceStudySupportReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-study-support-reviews')
    ->name('sv.p768.')
    ->group(function () {
        Route::get('/', [LearningResourceStudySupportReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceStudySupportReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceStudySupportReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningResourceStudySupportReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningResourceStudySupportReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningResourceStudySupportReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningResourceStudySupportReviewsController::class, 'destroy'])->name('destroy');
    });
