<?php

use App\Http\Controllers\CourseLearnerExperienceReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('course-learner-experience-reviews', CourseLearnerExperienceReviewController::class)
        ->parameters(['course-learner-experience-reviews' => 'record'])
        ->names([
            'index' => 'course_learner_experience_reviews.index',
            'create' => 'course_learner_experience_reviews.create',
            'store' => 'course_learner_experience_reviews.store',
            'edit' => 'course_learner_experience_reviews.edit',
            'update' => 'course_learner_experience_reviews.update',
            'destroy' => 'course_learner_experience_reviews.destroy',
        ])->except(['show']);
});
