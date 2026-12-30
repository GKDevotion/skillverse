<?php

use App\Http\Controllers\CourseInstructorFeedbackActionResolutionAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-instructor-feedback-action-resolution-assessments')
    ->name('course-instructor-feedback-action-resolution-assessments.')
    ->group(function () {
        Route::get('/', [CourseInstructorFeedbackActionResolutionAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CourseInstructorFeedbackActionResolutionAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CourseInstructorFeedbackActionResolutionAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseInstructorFeedbackActionResolutionAssessmentController::class, 'show'])->name('show');
    });
