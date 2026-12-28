<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneAcknowledgements\Http\Controllers\RetentionMilestoneAcknowledgementController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-acknowledgements')->name('focus-zone.retention.milestone-acknowledgements.')->group(function () {
    Route::get('/', [RetentionMilestoneAcknowledgementController::class, 'index'])->name('index');
    Route::post('/', [RetentionMilestoneAcknowledgementController::class, 'store'])->name('store');
    Route::delete('/{acknowledgement}', [RetentionMilestoneAcknowledgementController::class, 'destroy'])->whereNumber('acknowledgement')->name('destroy');
});
