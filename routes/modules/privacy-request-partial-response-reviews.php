<?php
use App\Http\Controllers\PrivacyRequestPartialResponseReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-partial-response-reviews', PrivacyRequestPartialResponseReviewController::class)->names('privacy.request.partial.response.reviews');
});
