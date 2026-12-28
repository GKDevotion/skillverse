<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceIssueEscalationController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-issue-escalations')->name('focus_zone_retention_governance_issue_escalations.')->group(function () {
    Route::get('/', [GovernanceIssueEscalationController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceIssueEscalationController::class, 'create'])->name('create');
    Route::post('/', [GovernanceIssueEscalationController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceIssueEscalationController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceIssueEscalationController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceIssueEscalationController::class, 'destroy'])->name('destroy');
});
