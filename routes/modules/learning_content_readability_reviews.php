<?php

use App\Http\Controllers\LearningContentReadabilityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('learning-content-readability-reviews', LearningContentReadabilityReviewController::class)
        ->parameters(['learning-content-readability-reviews' => 'record'])
        ->names([
            'index' => 'learning_content_readability_reviews.index',
            'create' => 'learning_content_readability_reviews.create',
            'store' => 'learning_content_readability_reviews.store',
            'edit' => 'learning_content_readability_reviews.edit',
            'update' => 'learning_content_readability_reviews.update',
            'destroy' => 'learning_content_readability_reviews.destroy',
        ])->except(['show']);
});
