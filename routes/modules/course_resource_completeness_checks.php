<?php

use App\Http\Controllers\CourseResourceCompletenessCheckController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('course-resource-completeness-checks', CourseResourceCompletenessCheckController::class)
        ->parameters(['course-resource-completeness-checks' => 'record'])
        ->names([
            'index' => 'course_resource_completeness_checks.index',
            'create' => 'course_resource_completeness_checks.create',
            'store' => 'course_resource_completeness_checks.store',
            'edit' => 'course_resource_completeness_checks.edit',
            'update' => 'course_resource_completeness_checks.update',
            'destroy' => 'course_resource_completeness_checks.destroy',
        ])->except(['show']);
});
