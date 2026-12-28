<?php

use App\Http\Controllers\PrivacyRequestArchiveReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-archive-reviews', PrivacyRequestArchiveReviewController::class)
        ->names('privacy.request.archive.reviews');
});
