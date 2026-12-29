<?php
use App\Http\Controllers\PrivacyRequestSecureTransferAssessmentController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function() { Route::resource('privacy-request-secure-transfer-assessments',PrivacyRequestSecureTransferAssessmentController::class)->names('privacy.request.secure.transfer.assessments'); });
