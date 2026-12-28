<?php
use App\Http\Controllers\PrivacyRequestCompletionCertificationRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-completion-certification-records', PrivacyRequestCompletionCertificationRecordController::class)->names('privacy.request.completion.certification.records');
});
