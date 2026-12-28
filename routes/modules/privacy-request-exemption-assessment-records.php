<?php
use App\Http\Controllers\PrivacyRequestExemptionAssessmentRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-exemption-assessment-records', PrivacyRequestExemptionAssessmentRecordController::class)->names('privacy.request.exemption.assessment.records');
});
