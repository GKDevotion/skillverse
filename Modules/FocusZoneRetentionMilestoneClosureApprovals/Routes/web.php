<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneClosureApprovals\Http\Controllers\ClosureApprovalController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-closure-approvals')->name('focus-zone.retention.milestone.closure-approvals.')->group(function () {
    Route::get('/', [ClosureApprovalController::class, 'index'])->name('index');
    Route::post('/', [ClosureApprovalController::class, 'store'])->name('store');
    Route::patch('/{closureApproval}', [ClosureApprovalController::class, 'update'])->name('update');
});
