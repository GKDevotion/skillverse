<?php

use App\Http\Controllers\CourseLessonQualityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-lesson-quality-reviews')
    ->name('sv.p603.')
    ->group(function () {
        Route::get('/', [CourseLessonQualityReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseLessonQualityReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseLessonQualityReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseLessonQualityReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLessonQualityReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLessonQualityReviewController::class, 'destroy'])->name('destroy');
    });
