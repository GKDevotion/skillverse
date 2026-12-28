<?php

use App\Http\Controllers\PrivacyRequestCaseTransferRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-case-transfer-records', PrivacyRequestCaseTransferRecordController::class)->names('privacy.request.case.transfer.records');
});
