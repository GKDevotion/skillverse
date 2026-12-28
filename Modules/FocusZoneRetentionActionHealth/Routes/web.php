<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionActionHealth\Http\Controllers\RetentionActionHealthController;

Route::middleware(['auth'])->prefix('my-focus-zone-retention-action-health')
    ->name('focus-zone-retention-action-health.')->group(function () {
        Route::get('/', [RetentionActionHealthController::class, 'index'])->name('index');
        Route::get('/export', [RetentionActionHealthController::class, 'export'])->name('export');
    });
