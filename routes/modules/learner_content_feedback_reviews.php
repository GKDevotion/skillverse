<?php

use App\Http\Controllers\LearnerContentFeedbackReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('learner-content-feedback-reviews', LearnerContentFeedbackReviewController::class)
        ->parameters(['learner-content-feedback-reviews' => 'record'])
        ->names([
            'index' => 'learner_content_feedback_reviews.index',
            'create' => 'learner_content_feedback_reviews.create',
            'store' => 'learner_content_feedback_reviews.store',
            'show' => 'learner_content_feedback_reviews.show',
            'edit' => 'learner_content_feedback_reviews.edit',
            'update' => 'learner_content_feedback_reviews.update',
            'destroy' => 'learner_content_feedback_reviews.destroy',
        ])->except(['show']);
});
