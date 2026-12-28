<?php
use App\Http\Controllers\PrivacyRequestQueueReviewController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function () {
    Route::resource('privacy-request-queue-reviews', PrivacyRequestQueueReviewController::class)->names('privacy.request.queue.reviews');
});
