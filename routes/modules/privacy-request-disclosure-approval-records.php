<?php

use App\Http\Controllers\PrivacyRequestDisclosureApprovalRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-disclosure-approval-records', PrivacyRequestDisclosureApprovalRecordController::class)->names('privacy.request.disclosure.approval.records');
});
