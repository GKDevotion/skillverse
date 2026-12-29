<?php

use App\Http\Controllers\CourseContentAccuracyReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-content-accuracy-reviews')
    ->name('sv.p533.')
    ->group(function () {
        Route::get('/', [CourseContentAccuracyReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseContentAccuracyReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseContentAccuracyReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseContentAccuracyReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseContentAccuracyReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseContentAccuracyReviewController::class, 'destroy'])->name('destroy');
    });
