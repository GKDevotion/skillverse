<?php

use App\Http\Controllers\AssessmentRubricReviewRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('assessment-rubric-review-records', AssessmentRubricReviewRecordController::class)
        ->parameters(['assessment-rubric-review-records' => 'record'])
        ->names([
            'index' => 'assessment_rubric_review_records.index',
            'create' => 'assessment_rubric_review_records.create',
            'store' => 'assessment_rubric_review_records.store',
            'edit' => 'assessment_rubric_review_records.edit',
            'update' => 'assessment_rubric_review_records.update',
            'destroy' => 'assessment_rubric_review_records.destroy',
        ])->except(['show']);
});
