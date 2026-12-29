<?php

use App\Http\Controllers\CourseLessonNavigationReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-lesson-navigation-reviews')
    ->name('sv.p653.')
    ->group(function () {
        Route::get('/', [CourseLessonNavigationReviewsController::class, 'index'])->name('index');
        Route::get('/create', [CourseLessonNavigationReviewsController::class, 'create'])->name('create');
        Route::post('/', [CourseLessonNavigationReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseLessonNavigationReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLessonNavigationReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLessonNavigationReviewsController::class, 'destroy'])->name('destroy');
    });
