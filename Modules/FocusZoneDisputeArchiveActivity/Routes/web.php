<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneDisputeArchiveActivity\Http\Controllers\DisputeArchiveActivityController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-focus-zone-dispute-archive-activity', [DisputeArchiveActivityController::class, 'index'])
        ->name('focus-zone.dispute-archive-activity.index');
});
