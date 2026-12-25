<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneDisputeRetentionReviews\Http\Controllers\DisputeRetentionReviewController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-focus-zone-dispute-retention-reviews', [DisputeRetentionReviewController::class, 'index'])
        ->name('focus-zone.dispute-retention-reviews.index');
    Route::post('/my-focus-zone-dispute-archive/{archive}/retention-review', [DisputeRetentionReviewController::class, 'store'])
        ->whereNumber('archive')->name('focus-zone.dispute-retention-reviews.store');
});
