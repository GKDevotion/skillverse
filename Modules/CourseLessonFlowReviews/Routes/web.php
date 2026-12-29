<?php

use App\Http\Controllers\CourseLessonFlowReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-lesson-flow-reviews')
    ->name('sv.p643.')
    ->group(function () {
        Route::get('/', [CourseLessonFlowReviewsController::class, 'index'])->name('index');
        Route::get('/create', [CourseLessonFlowReviewsController::class, 'create'])->name('create');
        Route::post('/', [CourseLessonFlowReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseLessonFlowReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLessonFlowReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLessonFlowReviewsController::class, 'destroy'])->name('destroy');
    });
