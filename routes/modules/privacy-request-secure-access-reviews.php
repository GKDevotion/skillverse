<?php
use App\Http\Controllers\PrivacyRequestSecureAccessReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-secure-access-reviews', PrivacyRequestSecureAccessReviewController::class)->names('privacy.request.secure.access.reviews');
});
