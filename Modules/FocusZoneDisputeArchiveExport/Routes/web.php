<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneDisputeArchiveExport\Http\Controllers\DisputeArchiveExportController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-focus-zone-dispute-archive/export', [DisputeArchiveExportController::class, 'export'])
        ->name('focus-zone.dispute-archive.export');
});
