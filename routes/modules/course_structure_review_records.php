<?php

use App\Http\Controllers\CourseStructureReviewRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('course-structure-review-records', CourseStructureReviewRecordController::class)
        ->parameters(['course-structure-review-records' => 'record'])
        ->names([
            'index' => 'course_structure_review_records.index',
            'create' => 'course_structure_review_records.create',
            'store' => 'course_structure_review_records.store',
            'edit' => 'course_structure_review_records.edit',
            'update' => 'course_structure_review_records.update',
            'destroy' => 'course_structure_review_records.destroy',
        ])->except(['show']);
});
