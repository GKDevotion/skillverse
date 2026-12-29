<?php

use App\Http\Controllers\CoursePrerequisiteReviewRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('course-prerequisite-review-records', CoursePrerequisiteReviewRecordController::class)
        ->parameters(['course-prerequisite-review-records' => 'record'])
        ->names([
            'index' => 'course_prerequisite_review_records.index',
            'create' => 'course_prerequisite_review_records.create',
            'store' => 'course_prerequisite_review_records.store',
            'edit' => 'course_prerequisite_review_records.edit',
            'update' => 'course_prerequisite_review_records.update',
            'destroy' => 'course_prerequisite_review_records.destroy',
        ])->except(['show']);
});
