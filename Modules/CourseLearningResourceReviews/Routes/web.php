<?php

use App\Http\Controllers\CourseLearningResourceReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-learning-resource-reviews')
    ->name('sv.p580.')
    ->group(function () {
        Route::get('/', [CourseLearningResourceReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseLearningResourceReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseLearningResourceReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseLearningResourceReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLearningResourceReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLearningResourceReviewController::class, 'destroy'])->name('destroy');
    });
