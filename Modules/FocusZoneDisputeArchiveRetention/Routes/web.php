<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneDisputeArchiveRetention\Http\Controllers\DisputeArchiveRetentionController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-focus-zone-dispute-archive-retention', [DisputeArchiveRetentionController::class, 'index'])
        ->name('focus-zone.dispute-archive-retention.index');
});
