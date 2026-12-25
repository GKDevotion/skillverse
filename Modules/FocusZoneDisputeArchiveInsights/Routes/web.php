<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneDisputeArchiveInsights\Http\Controllers\DisputeArchiveInsightsController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-focus-zone-dispute-archive-insights', [DisputeArchiveInsightsController::class, 'index'])
        ->name('focus-zone.dispute-archive-insights.index');
});
