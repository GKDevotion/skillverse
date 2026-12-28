<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionActionReminders\Http\Controllers\RetentionActionReminderController;

Route::middleware(['auth'])->prefix('my-focus-zone-retention-action-reminders')
    ->name('focus-zone-retention-action-reminders.')->group(function () {
        Route::get('/', [RetentionActionReminderController::class, 'index'])->name('index');
        Route::post('/', [RetentionActionReminderController::class, 'store'])->name('store');
        Route::patch('/{reminder}/cancel', [RetentionActionReminderController::class, 'cancel'])->name('cancel');
    });
