<?php

use App\Http\Controllers\CourseEnrollmentReadinessCheckController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('course-enrollment-readiness-checks', CourseEnrollmentReadinessCheckController::class)
        ->parameters(['course-enrollment-readiness-checks' => 'record'])
        ->names([
            'index' => 'course_enrollment_readiness_checks.index',
            'create' => 'course_enrollment_readiness_checks.create',
            'store' => 'course_enrollment_readiness_checks.store',
            'edit' => 'course_enrollment_readiness_checks.edit',
            'update' => 'course_enrollment_readiness_checks.update',
            'destroy' => 'course_enrollment_readiness_checks.destroy',
        ])->except(['show']);
});
