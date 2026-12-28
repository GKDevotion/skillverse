<?php

use App\Http\Controllers\PrivacyRequestThirdPartyCoordinationLogController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-third-party-coordination-logs', PrivacyRequestThirdPartyCoordinationLogController::class)->names('privacy.request.third.party.coordination.logs');
});
