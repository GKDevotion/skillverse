<?php

use App\Http\Controllers\PrivacyGovernanceDecisionsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-governance-decisions')->name('privacy_governance_decisions.')->group(function () {
    Route::get('/', [PrivacyGovernanceDecisionsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyGovernanceDecisionsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyGovernanceDecisionsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyGovernanceDecisionsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyGovernanceDecisionsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyGovernanceDecisionsController::class, 'destroy'])->name('destroy');
});
