<?php

use App\Http\Controllers\PrivacyRequestPolicyMappingReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-policy-mapping-reviews', PrivacyRequestPolicyMappingReviewController::class)
        ->names('privacy.request.policy.mapping.reviews');
});
