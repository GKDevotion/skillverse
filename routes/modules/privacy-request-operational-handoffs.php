<?php

use App\Http\Controllers\PrivacyRequestOperationalHandoffController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-operational-handoffs', PrivacyRequestOperationalHandoffController::class)
        ->names('privacy.request.operational.handoffs');
});
