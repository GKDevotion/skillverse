<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceKpiController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-kpis')->name('focus_zone_retention_governance_kpis.')->group(function () {
    Route::get('/', [GovernanceKpiController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceKpiController::class, 'create'])->name('create');
    Route::post('/', [GovernanceKpiController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceKpiController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceKpiController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceKpiController::class, 'destroy'])->name('destroy');
});
