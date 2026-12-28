<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceEvidenceController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-evidence')->name('focus-zone-retention-governance-evidence.')->group(function () {
    Route::get('/', [GovernanceEvidenceController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceEvidenceController::class, 'create'])->name('create');
    Route::post('/', [GovernanceEvidenceController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceEvidenceController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceEvidenceController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceEvidenceController::class, 'destroy'])->name('destroy');
});
