<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceAuditScheduleController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-audit-schedules')->name('focus_zone_retention_governance_audit_schedules.')->group(function () {
    Route::get('/', [GovernanceAuditScheduleController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceAuditScheduleController::class, 'create'])->name('create');
    Route::post('/', [GovernanceAuditScheduleController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceAuditScheduleController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceAuditScheduleController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceAuditScheduleController::class, 'destroy'])->name('destroy');
});
