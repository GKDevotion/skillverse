<?php

use App\Http\Controllers\GovernancePrivacyRisksController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-privacy-risks')
    ->name('governance-privacy-risks.')
    ->group(function () {
        Route::get('/', [GovernancePrivacyRisksController::class, 'index'])->name('index');
        Route::get('/create', [GovernancePrivacyRisksController::class, 'create'])->name('create');
        Route::post('/', [GovernancePrivacyRisksController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernancePrivacyRisksController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernancePrivacyRisksController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernancePrivacyRisksController::class, 'destroy'])->name('destroy');
    });
