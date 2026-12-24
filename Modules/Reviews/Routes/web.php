<?php

use Illuminate\Support\Facades\Route;
use Modules\Reviews\Http\Controllers\CourseReviewController;
use Modules\Reviews\Http\Controllers\AdminCourseReviewController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/courses/{courseId}/reviews', [CourseReviewController::class, 'store'])
        ->whereNumber('courseId')->name('courses.reviews.store');
});
Route::middleware('web')->group(function () {
    Route::get('/courses/{courseId}/reviews', [CourseReviewController::class, 'index'])
        ->whereNumber('courseId')->name('courses.reviews.index');
});
Route::middleware(['web', 'auth'])->prefix('admin/course-reviews')->name('admin.course-reviews.')->group(function () {
    Route::get('/', [AdminCourseReviewController::class, 'index'])->name('index');
    Route::patch('/{courseReview}', [AdminCourseReviewController::class, 'update'])->name('update');
});
