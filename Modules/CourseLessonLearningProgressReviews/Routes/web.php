<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseLessonLearningProgressReviewsController;

Route::middleware(['web', 'auth'])->prefix('course-lesson-learning-progress-reviews')->name('sv.p733.')->group(function () {
    Route::get('/', [CourseLessonLearningProgressReviewsController::class, 'index'])->name('index');
    Route::get('/create', [CourseLessonLearningProgressReviewsController::class, 'create'])->name('create');
    Route::post('/', [CourseLessonLearningProgressReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseLessonLearningProgressReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [CourseLessonLearningProgressReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseLessonLearningProgressReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseLessonLearningProgressReviewsController::class, 'destroy'])->name('destroy');
});
