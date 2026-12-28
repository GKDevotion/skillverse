<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionActionDashboard\Http\Controllers\RetentionActionDashboardController;

Route::middleware(['auth'])->prefix('my-focus-zone-retention-action-dashboard')
    ->name('focus-zone-retention-action-dashboard.')->group(function () {
        Route::get('/', [RetentionActionDashboardController::class, 'index'])->name('index');
        Route::get('/export', [RetentionActionDashboardController::class, 'export'])->name('export');
    });
