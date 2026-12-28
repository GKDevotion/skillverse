<?php

use App\Http\Controllers\PrivacyRequestReopenEligibilityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-reopen-eligibility-reviews', PrivacyRequestReopenEligibilityReviewController::class)->names('privacy.request.reopen.eligibility.reviews');
});
