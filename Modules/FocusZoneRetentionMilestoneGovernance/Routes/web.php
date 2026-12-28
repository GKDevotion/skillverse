<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneGovernance\Http\Controllers\RetentionMilestoneGovernanceController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-governance')->name('focus-zone.retention.milestone-governance.')->group(function () {
    Route::get('/', [RetentionMilestoneGovernanceController::class, 'index'])->name('index');
    Route::get('/export', [RetentionMilestoneGovernanceController::class, 'export'])->name('export');
});
