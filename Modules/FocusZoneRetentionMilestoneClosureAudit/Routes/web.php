<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneClosureAudit\Http\Controllers\ClosureAuditController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-closure-audit')->name('focus-zone.retention.milestone.closure-audit.')->group(function () {
    Route::get('/', [ClosureAuditController::class, 'index'])->name('index');
    Route::get('/export', [ClosureAuditController::class, 'export'])->name('export');
});
