<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneDisputeArchiveCompliance\Http\Controllers\DisputeArchiveComplianceController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-focus-zone-dispute-archive-compliance', [DisputeArchiveComplianceController::class, 'index'])
        ->name('focus-zone.dispute-archive-compliance.index');
});
