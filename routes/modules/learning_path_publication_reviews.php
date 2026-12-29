<?php

use App\Http\Controllers\LearningPathPublicationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('learning-path-publication-reviews', LearningPathPublicationReviewController::class)
        ->parameters(['learning-path-publication-reviews' => 'record'])
        ->names([
            'index' => 'learning_path_publication_reviews.index',
            'create' => 'learning_path_publication_reviews.create',
            'store' => 'learning_path_publication_reviews.store',
            'edit' => 'learning_path_publication_reviews.edit',
            'update' => 'learning_path_publication_reviews.update',
            'destroy' => 'learning_path_publication_reviews.destroy',
        ])->except(['show']);
});
