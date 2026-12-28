<?php
use App\Http\Controllers\PrivacyRequestAccessibilityReviewController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function () {
    Route::resource('privacy-request-accessibility-reviews', PrivacyRequestAccessibilityReviewController::class)->names('privacy.request.accessibility.reviews');
});
