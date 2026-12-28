<?php
use App\Http\Controllers\PrivacyRequestSearchCoverageReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-search-coverage-reviews', PrivacyRequestSearchCoverageReviewController::class)->names('privacy.request.search.coverage.reviews');
});
