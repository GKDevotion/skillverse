<?php

use App\Http\Controllers\CourseInstructorLearnerEngagementQualityAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-instructor-learner-engagement-quality-assessments')
    ->name('course-instructor-learner-engagement-quality-assessments.')
    ->group(function () {
        Route::get('/', [CourseInstructorLearnerEngagementQualityAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CourseInstructorLearnerEngagementQualityAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CourseInstructorLearnerEngagementQualityAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseInstructorLearnerEngagementQualityAssessmentController::class, 'show'])->name('show');
    });
