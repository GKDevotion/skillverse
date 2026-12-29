<?php

use App\Http\Controllers\MediaUsagePermissionReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('media-usage-permission-reviews', MediaUsagePermissionReviewController::class)
        ->parameters(['media-usage-permission-reviews' => 'record'])
        ->names([
            'index' => 'media_usage_permission_reviews.index',
            'create' => 'media_usage_permission_reviews.create',
            'store' => 'media_usage_permission_reviews.store',
            'edit' => 'media_usage_permission_reviews.edit',
            'update' => 'media_usage_permission_reviews.update',
            'destroy' => 'media_usage_permission_reviews.destroy',
        ])->except(['show']);
});
