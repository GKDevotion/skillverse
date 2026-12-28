<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionActionMilestones\Http\Controllers\RetentionActionMilestoneController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-action-milestones')->name('focus-zone.retention-action-milestones.')->group(function () {
    Route::get('/', [RetentionActionMilestoneController::class, 'index'])->name('index');
    Route::post('/', [RetentionActionMilestoneController::class, 'store'])->name('store');
    Route::patch('/{milestone}', [RetentionActionMilestoneController::class, 'update'])->name('update');
    Route::delete('/{milestone}', [RetentionActionMilestoneController::class, 'destroy'])->name('destroy');
});
