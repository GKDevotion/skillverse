<?php

use App\Http\Controllers\LearningMaterialFormatReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('learning-material-format-reviews', LearningMaterialFormatReviewController::class)
        ->parameters(['learning-material-format-reviews' => 'record'])
        ->names([
            'index' => 'learning_material_format_reviews.index',
            'create' => 'learning_material_format_reviews.create',
            'store' => 'learning_material_format_reviews.store',
            'edit' => 'learning_material_format_reviews.edit',
            'update' => 'learning_material_format_reviews.update',
            'destroy' => 'learning_material_format_reviews.destroy',
        ])->except(['show']);
});
