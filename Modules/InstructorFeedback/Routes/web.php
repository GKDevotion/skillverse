<?php

use Illuminate\Support\Facades\Route;
use Modules\InstructorFeedback\Http\Controllers\InstructorFeedbackController;

Route::get('/instructors/{instructorId}/reviews', [InstructorFeedbackController::class, 'publicReviews'])
    ->whereNumber('instructorId')->name('instructors.reviews');

Route::middleware(['web', 'auth'])->get('/instructor/my-feedback', [InstructorFeedbackController::class, 'index'])
    ->name('instructor.feedback');
