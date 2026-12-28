<?php

use App\Http\Controllers\PrivacyRequestContactVerificationRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-contact-verification-records', PrivacyRequestContactVerificationRecordController::class)->names('privacy.request.contact.verification.records');
});
