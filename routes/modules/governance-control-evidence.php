<?php

use App\Http\Controllers\GovernanceControlEvidenceController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-control-evidence')->name('governance-control-evidence.')->group(function () {
    Route::get('/', [GovernanceControlEvidenceController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceControlEvidenceController::class, 'create'])->name('create');
    Route::post('/', [GovernanceControlEvidenceController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceControlEvidenceController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceControlEvidenceController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceControlEvidenceController::class, 'destroy'])->name('destroy');
});
