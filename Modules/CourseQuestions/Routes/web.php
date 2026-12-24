<?php

use Illuminate\Support\Facades\Route;
use Modules\CourseQuestions\Http\Controllers\CourseQuestionController;

Route::prefix('courses/{courseId}/questions')->name('course-questions.')->group(function () {
    Route::get('/', [CourseQuestionController::class, 'index'])->name('index');
    Route::middleware('auth')->group(function () {
        Route::post('/', [CourseQuestionController::class, 'store'])->name('store');
        Route::post('/{question}/answers', [CourseQuestionController::class, 'answer'])->name('answer');
    });
});
