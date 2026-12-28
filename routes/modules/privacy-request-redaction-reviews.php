<?php
use App\Http\Controllers\PrivacyRequestRedactionReviewController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function () {
    Route::resource('privacy-request-redaction-reviews', PrivacyRequestRedactionReviewController::class)->names('privacy.request.redaction.reviews');
});
