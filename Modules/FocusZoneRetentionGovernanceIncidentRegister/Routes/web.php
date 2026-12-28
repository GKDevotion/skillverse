<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceIncidentController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-incidents')->name('focus_zone_retention_governance_incidents.')->group(function () {
    Route::get('/', [GovernanceIncidentController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceIncidentController::class, 'create'])->name('create');
    Route::post('/', [GovernanceIncidentController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceIncidentController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceIncidentController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceIncidentController::class, 'destroy'])->name('destroy');
});
