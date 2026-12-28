<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionActionEvidence\Http\Controllers\RetentionActionEvidenceController;

Route::middleware(['auth'])->prefix('my-focus-zone-retention-actions')
    ->name('focus-zone-retention-action-evidence.')->group(function () {
        Route::post('/{action}/evidence', [RetentionActionEvidenceController::class, 'store'])->name('store');
        Route::get('/evidence/{evidence}/download', [RetentionActionEvidenceController::class, 'download'])->name('download');
        Route::delete('/evidence/{evidence}', [RetentionActionEvidenceController::class, 'destroy'])->name('destroy');
    });
