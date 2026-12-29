<?php

use App\Http\Controllers\InstructorProfileContentReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('instructor-profile-content-reviews', InstructorProfileContentReviewController::class)
        ->parameters(['instructor-profile-content-reviews' => 'record'])
        ->names([
            'index' => 'instructor_profile_content_reviews.index',
            'create' => 'instructor_profile_content_reviews.create',
            'store' => 'instructor_profile_content_reviews.store',
            'edit' => 'instructor_profile_content_reviews.edit',
            'update' => 'instructor_profile_content_reviews.update',
            'destroy' => 'instructor_profile_content_reviews.destroy',
        ])->except(['show']);
});
