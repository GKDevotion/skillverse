<?php

use App\Http\Controllers\PrivacyRequestCommunicationPreferenceController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-communication-preferences', PrivacyRequestCommunicationPreferenceController::class)->names('privacy.request.communication.preferences');
});
