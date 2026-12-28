<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceAuditFindingController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-audit-findings')->name('focus_zone_retention_governance_audit_findings.')->group(function () {
    Route::get('/', [GovernanceAuditFindingController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceAuditFindingController::class, 'create'])->name('create');
    Route::post('/', [GovernanceAuditFindingController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceAuditFindingController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceAuditFindingController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceAuditFindingController::class, 'destroy'])->name('destroy');
});
