<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionReviewReminders\Http\Controllers\RetentionReviewReminderController;

Route::middleware(['auth'])->prefix('my-focus-zone-retention-review-reminders')
    ->name('focus-zone.retention-review-reminders.')
    ->group(function () {
        Route::get('/', [RetentionReviewReminderController::class, 'index'])->name('index');
        Route::post('/', [RetentionReviewReminderController::class, 'store'])->name('store');
        Route::patch('/{reminder}/status', [RetentionReviewReminderController::class, 'updateStatus'])->name('status');
    });
