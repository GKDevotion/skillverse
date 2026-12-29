<?php
use App\Http\Controllers\PrivacyRequestAuditTrailReviewController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function() { Route::resource('privacy-request-audit-trail-reviews',PrivacyRequestAuditTrailReviewController::class)->names('privacy.request.audit.trail.reviews'); });
