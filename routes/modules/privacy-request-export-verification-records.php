<?php

use App\Http\Controllers\PrivacyRequestExportVerificationRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-export-verification-records', PrivacyRequestExportVerificationRecordController::class)
        ->names('privacy.request.export.verification.records');
});
