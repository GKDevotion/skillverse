<?php

use App\Http\Controllers\ContentExpiryReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('content-expiry-reviews', ContentExpiryReviewController::class)
        ->parameters(['content-expiry-reviews' => 'record'])
        ->names([
            'index' => 'content_expiry_reviews.index',
            'create' => 'content_expiry_reviews.create',
            'store' => 'content_expiry_reviews.store',
            'show' => 'content_expiry_reviews.show',
            'edit' => 'content_expiry_reviews.edit',
            'update' => 'content_expiry_reviews.update',
            'destroy' => 'content_expiry_reviews.destroy',
        ])->except(['show']);
});
