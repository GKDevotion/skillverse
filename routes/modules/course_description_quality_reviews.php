<?php

use App\Http\Controllers\CourseDescriptionQualityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('course-description-quality-reviews', CourseDescriptionQualityReviewController::class)
        ->parameters(['course-description-quality-reviews' => 'record'])
        ->names([
            'index' => 'course_description_quality_reviews.index',
            'create' => 'course_description_quality_reviews.create',
            'store' => 'course_description_quality_reviews.store',
            'edit' => 'course_description_quality_reviews.edit',
            'update' => 'course_description_quality_reviews.update',
            'destroy' => 'course_description_quality_reviews.destroy',
        ])->except(['show']);
});
