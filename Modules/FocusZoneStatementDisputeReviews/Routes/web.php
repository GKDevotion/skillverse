<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementDisputeReviews\Http\Controllers\StatementDisputeReviewController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-focus-zone-dispute-reviews', [StatementDisputeReviewController::class, 'index'])
        ->name('focus-zone.dispute-reviews.index');
    Route::post('/my-focus-zone-statement-disputes/{case}/review', [StatementDisputeReviewController::class, 'store'])
        ->whereNumber('case')->name('focus-zone.dispute-reviews.store');
});
