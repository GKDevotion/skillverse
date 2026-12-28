<?php

use App\Http\Controllers\PrivacyRequestTrendAnalysisController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-trend-analyses', PrivacyRequestTrendAnalysisController::class)
        ->names('privacy.request.trend.analyses');
});
