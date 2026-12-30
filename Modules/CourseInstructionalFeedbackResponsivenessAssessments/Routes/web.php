<?php

use App\Http\Controllers\CourseInstructionalFeedbackResponsivenessAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-instructional-feedback-responsiveness-assessments')
    ->name('course-instructional-feedback-responsiveness-assessments.')
    ->group(function () {
        Route::get('/', [CourseInstructionalFeedbackResponsivenessAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CourseInstructionalFeedbackResponsivenessAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CourseInstructionalFeedbackResponsivenessAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseInstructionalFeedbackResponsivenessAssessmentController::class, 'show'])->name('show');
    });
