<?php

use App\Http\Controllers\PrivacyRequestRegulatorResponseRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-regulator-response-records', PrivacyRequestRegulatorResponseRecordController::class)
        ->names('privacy.request.regulator.response.records');
});
