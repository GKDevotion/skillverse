<?php

use App\Http\Controllers\CourseCurriculumChangeRequestController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('course-curriculum-change-requests', CourseCurriculumChangeRequestController::class)
        ->parameters(['course-curriculum-change-requests' => 'record'])
        ->names([
            'index' => 'course_curriculum_change_requests.index',
            'create' => 'course_curriculum_change_requests.create',
            'store' => 'course_curriculum_change_requests.store',
            'edit' => 'course_curriculum_change_requests.edit',
            'update' => 'course_curriculum_change_requests.update',
            'destroy' => 'course_curriculum_change_requests.destroy',
        ])->except(['show']);
});
