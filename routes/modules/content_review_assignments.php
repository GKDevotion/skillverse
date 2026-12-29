<?php

use App\Http\Controllers\ContentReviewAssignmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('content-review-assignments', ContentReviewAssignmentController::class)
        ->parameters(['content-review-assignments' => 'record'])
        ->names([
            'index' => 'content_review_assignments.index',
            'create' => 'content_review_assignments.create',
            'store' => 'content_review_assignments.store',
            'edit' => 'content_review_assignments.edit',
            'update' => 'content_review_assignments.update',
            'destroy' => 'content_review_assignments.destroy',
        ])->except(['show']);
});
