<?php

use App\Http\Controllers\LearningContentAccessibilityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('learning-content-accessibility-reviews', LearningContentAccessibilityReviewController::class)
        ->parameters(['learning-content-accessibility-reviews' => 'record'])
        ->names([
            'index' => 'learning_content_accessibility_reviews.index',
            'create' => 'learning_content_accessibility_reviews.create',
            'store' => 'learning_content_accessibility_reviews.store',
            'show' => 'learning_content_accessibility_reviews.show',
            'edit' => 'learning_content_accessibility_reviews.edit',
            'update' => 'learning_content_accessibility_reviews.update',
            'destroy' => 'learning_content_accessibility_reviews.destroy',
        ])->except(['show']);
});
