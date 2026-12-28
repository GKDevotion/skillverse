<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneUpdates\Http\Controllers\RetentionMilestoneUpdateController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-updates')->name('focus-zone.retention-milestone-updates.')->group(function () {
    Route::get('/', [RetentionMilestoneUpdateController::class, 'index'])->name('index');
    Route::post('/', [RetentionMilestoneUpdateController::class, 'store'])->name('store');
    Route::delete('/{update}', [RetentionMilestoneUpdateController::class, 'destroy'])->name('destroy');
});
