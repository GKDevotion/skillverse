<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionActionChecklists\Http\Controllers\RetentionActionChecklistController;

Route::middleware(['auth'])->prefix('my-focus-zone-retention-action-checklists')
    ->name('focus-zone-retention-action-checklists.')->group(function () {
        Route::get('/', [RetentionActionChecklistController::class, 'index'])->name('index');
        Route::post('/', [RetentionActionChecklistController::class, 'store'])->name('store');
        Route::patch('/{item}/toggle', [RetentionActionChecklistController::class, 'toggle'])->name('toggle');
        Route::delete('/{item}', [RetentionActionChecklistController::class, 'destroy'])->name('destroy');
    });
