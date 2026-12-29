<?php
use App\Http\Controllers\PrivacyRequestServiceOutcomeReviewController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function() { Route::resource('privacy-request-service-outcome-reviews',PrivacyRequestServiceOutcomeReviewController::class)->names('privacy.request.service.outcome.reviews'); });
