<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionActionEscalations\Http\Controllers\RetentionActionEscalationController;

Route::middleware(['auth'])->prefix('my-focus-zone-retention-action-escalations')
    ->name('focus-zone-retention-action-escalations.')->group(function () {
        Route::get('/', [RetentionActionEscalationController::class, 'index'])->name('index');
        Route::post('/', [RetentionActionEscalationController::class, 'store'])->name('store');
        Route::put('/{escalation}', [RetentionActionEscalationController::class, 'update'])->name('update');
    });
