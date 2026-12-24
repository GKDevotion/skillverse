<?php

use Illuminate\Support\Facades\Route;
use Modules\Learning\Http\Controllers\CourseController;

Route::get('/courses', [CourseController::class, 'index'])->name('learning.courses.index');
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('learning.courses.show');

Route::middleware('auth')->group(function () {
    Route::post('/courses/{course:slug}/enrol', [CourseController::class, 'enrol'])->name('learning.enrol');
    Route::get('/my-learning', [CourseController::class, 'myLearning'])->name('learning.my');
    Route::get('/my-learning/{course:slug}', [CourseController::class, 'learn'])->name('learning.learn');
    Route::post('/my-learning/{course:slug}/lessons/{lesson}/complete', [CourseController::class, 'completeLesson'])->name('learning.lesson.complete');
});
