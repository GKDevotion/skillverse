<?php
use App\Http\Controllers\PrivacyRequestExceptionClosureReviewController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function() { Route::resource('privacy-request-exception-closure-reviews',PrivacyRequestExceptionClosureReviewController::class)->names('privacy.request.exception.closure.reviews'); });
