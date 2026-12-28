<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionComplianceReports\Http\Controllers\RetentionComplianceReportController;

Route::middleware(['auth'])->prefix('my-focus-zone-retention-compliance')
    ->name('focus-zone.retention-compliance.')
    ->group(function () {
        Route::get('/', [RetentionComplianceReportController::class, 'index'])->name('index');
        Route::get('/export', [RetentionComplianceReportController::class, 'export'])->name('export');
    });
