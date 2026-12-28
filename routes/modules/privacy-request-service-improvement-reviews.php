<?php
use App\Http\Controllers\PrivacyRequestServiceImprovementReviewController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function () {
    Route::resource('privacy-request-service-improvement-reviews', PrivacyRequestServiceImprovementReviewController::class)->names('privacy.request.service.improvement.reviews');
});
