<?php

use App\Http\Controllers\CourseInstructorSupportQualityAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-instructor-support-quality-assessments')
    ->name('course-instructor-support-quality-assessments.')
    ->group(function () {
        Route::get('/', [CourseInstructorSupportQualityAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CourseInstructorSupportQualityAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CourseInstructorSupportQualityAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseInstructorSupportQualityAssessmentController::class, 'show'])->name('show');
    });
