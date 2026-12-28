<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneChanges\Http\Controllers\RetentionMilestoneChangeController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-changes')->name('focus-zone.retention.milestone-changes.')->group(function () {
    Route::get('/', [RetentionMilestoneChangeController::class, 'index'])->name('index');
    Route::post('/', [RetentionMilestoneChangeController::class, 'store'])->name('store');
    Route::delete('/{change}', [RetentionMilestoneChangeController::class, 'destroy'])->whereNumber('change')->name('destroy');
});
