<?php

use App\Http\Controllers\CourseLearningOutcomeReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('course-learning-outcome-reviews', CourseLearningOutcomeReviewController::class)
        ->parameters(['course-learning-outcome-reviews' => 'record'])
        ->names([
            'index' => 'course_learning_outcome_reviews.index',
            'create' => 'course_learning_outcome_reviews.create',
            'store' => 'course_learning_outcome_reviews.store',
            'edit' => 'course_learning_outcome_reviews.edit',
            'update' => 'course_learning_outcome_reviews.update',
            'destroy' => 'course_learning_outcome_reviews.destroy',
        ])->except(['show']);
});
