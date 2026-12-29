<?php

use App\Http\Controllers\CourseLearningObjectiveReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-learning-objective-reviews')
    ->name('sv.p590.')
    ->group(function () {
        Route::get('/', [CourseLearningObjectiveReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseLearningObjectiveReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseLearningObjectiveReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseLearningObjectiveReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLearningObjectiveReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLearningObjectiveReviewController::class, 'destroy'])->name('destroy');
    });
