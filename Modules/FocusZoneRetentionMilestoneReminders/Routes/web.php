<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneReminders\Http\Controllers\RetentionMilestoneReminderController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-reminders')->name('focus-zone.retention-milestone-reminders.')->group(function () {
    Route::get('/', [RetentionMilestoneReminderController::class, 'index'])->name('index');
    Route::post('/', [RetentionMilestoneReminderController::class, 'store'])->name('store');
    Route::patch('/{reminder}', [RetentionMilestoneReminderController::class, 'update'])->name('update');
});
