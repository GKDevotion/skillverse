<?php

use App\Http\Controllers\LearningModuleCompletionReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('learning-module-completion-reviews', LearningModuleCompletionReviewController::class)
        ->parameters(['learning-module-completion-reviews' => 'record'])
        ->names([
            'index' => 'learning_module_completion_reviews.index',
            'create' => 'learning_module_completion_reviews.create',
            'store' => 'learning_module_completion_reviews.store',
            'edit' => 'learning_module_completion_reviews.edit',
            'update' => 'learning_module_completion_reviews.update',
            'destroy' => 'learning_module_completion_reviews.destroy',
        ])->except(['show']);
});
