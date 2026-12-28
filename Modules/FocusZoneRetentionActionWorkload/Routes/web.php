<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionActionWorkload\Http\Controllers\RetentionActionWorkloadController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-action-workload')->name('focus-zone.retention-action-workload.')->group(function () {
    Route::get('/', [RetentionActionWorkloadController::class, 'index'])->name('index');
    Route::get('/export', [RetentionActionWorkloadController::class, 'export'])->name('export');
});
