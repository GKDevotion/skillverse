<?php

use App\Http\Controllers\CourseContentRelevanceReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-content-relevance-reviews')
    ->name('sv.p597.')
    ->group(function () {
        Route::get('/', [CourseContentRelevanceReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseContentRelevanceReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseContentRelevanceReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseContentRelevanceReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseContentRelevanceReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseContentRelevanceReviewController::class, 'destroy'])->name('destroy');
    });
