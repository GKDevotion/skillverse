<?php

use App\Http\Controllers\PrivacyRequestScopeConfirmationRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-scope-confirmation-records', PrivacyRequestScopeConfirmationRecordController::class)->names('privacy.request.scope.confirmation.records');
});
