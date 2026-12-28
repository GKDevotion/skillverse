<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceAssuranceReportController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-assurance-reports')->name('focus_zone_retention_governance_assurance_reports.')->group(function () {
    Route::get('/', [GovernanceAssuranceReportController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceAssuranceReportController::class, 'create'])->name('create');
    Route::post('/', [GovernanceAssuranceReportController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceAssuranceReportController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceAssuranceReportController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceAssuranceReportController::class, 'destroy'])->name('destroy');
});
