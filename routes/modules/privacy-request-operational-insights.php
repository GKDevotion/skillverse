<?php

use App\Http\Controllers\PrivacyRequestOperationalInsightController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-operational-insights', PrivacyRequestOperationalInsightController::class)
        ->names('privacy.request.operational.insights');
});
