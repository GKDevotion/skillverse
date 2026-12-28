<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceDecisionController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-decisions-register')->name('focus_zone_retention_governance_decisions_register.')->group(function () {
    Route::get('/', [GovernanceDecisionController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceDecisionController::class, 'create'])->name('create');
    Route::post('/', [GovernanceDecisionController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceDecisionController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceDecisionController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceDecisionController::class, 'destroy'])->name('destroy');
});
