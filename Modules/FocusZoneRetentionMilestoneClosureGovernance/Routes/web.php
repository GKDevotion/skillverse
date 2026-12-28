<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneClosureGovernance\Http\Controllers\ClosureGovernanceController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-closure-governance')->name('focus-zone.retention.milestone.closure-governance.')->group(function () {
    Route::get('/', [ClosureGovernanceController::class, 'index'])->name('index');
});
