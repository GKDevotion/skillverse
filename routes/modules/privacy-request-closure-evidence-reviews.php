<?php

use App\Http\Controllers\PrivacyRequestClosureEvidenceReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-closure-evidence-reviews', PrivacyRequestClosureEvidenceReviewController::class)
        ->names('privacy.request.closure.evidence.reviews');
});
