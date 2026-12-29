<?php

use App\Http\Controllers\AssessmentContentReviewRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('assessment-content-review-records', AssessmentContentReviewRecordController::class)
        ->parameters(['assessment-content-review-records' => 'record'])
        ->names([
            'index' => 'assessment_content_review_records.index',
            'create' => 'assessment_content_review_records.create',
            'store' => 'assessment_content_review_records.store',
            'edit' => 'assessment_content_review_records.edit',
            'update' => 'assessment_content_review_records.update',
            'destroy' => 'assessment_content_review_records.destroy',
        ])->except(['show']);
});
