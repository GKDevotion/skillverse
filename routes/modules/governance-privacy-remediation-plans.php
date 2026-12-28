<?php

use App\Http\Controllers\GovernancePrivacyRemediationPlansController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-privacy-remediation-plans')
    ->name('governance-privacy-remediation-plans.')
    ->group(function () {
        Route::get('/', [GovernancePrivacyRemediationPlansController::class, 'index'])->name('index');
        Route::get('/create', [GovernancePrivacyRemediationPlansController::class, 'create'])->name('create');
        Route::post('/', [GovernancePrivacyRemediationPlansController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernancePrivacyRemediationPlansController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernancePrivacyRemediationPlansController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernancePrivacyRemediationPlansController::class, 'destroy'])->name('destroy');
    });
