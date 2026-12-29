<?php

use App\Http\Controllers\LearningActivitySuitabilityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('learning-activity-suitability-reviews', LearningActivitySuitabilityReviewController::class)
        ->parameters(['learning-activity-suitability-reviews' => 'record'])
        ->names([
            'index' => 'learning_activity_suitability_reviews.index',
            'create' => 'learning_activity_suitability_reviews.create',
            'store' => 'learning_activity_suitability_reviews.store',
            'edit' => 'learning_activity_suitability_reviews.edit',
            'update' => 'learning_activity_suitability_reviews.update',
            'destroy' => 'learning_activity_suitability_reviews.destroy',
        ])->except(['show']);
});
