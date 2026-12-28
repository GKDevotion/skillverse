<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceRemediationPlanController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-remediation-plans')->name('focus_zone_retention_governance_remediation_plans.')->group(function () {
    Route::get('/', [GovernanceRemediationPlanController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceRemediationPlanController::class, 'create'])->name('create');
    Route::post('/', [GovernanceRemediationPlanController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceRemediationPlanController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceRemediationPlanController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceRemediationPlanController::class, 'destroy'])->name('destroy');
});
