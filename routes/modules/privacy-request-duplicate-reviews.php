<?php

use App\Http\Controllers\PrivacyRequestDuplicateReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-duplicate-reviews', PrivacyRequestDuplicateReviewController::class)
        ->names('privacy.request.duplicate.reviews');
});
