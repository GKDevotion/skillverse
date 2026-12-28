<?php

use App\Http\Controllers\GovernancePrivacyAssuranceReportsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-privacy-assurance-reports')
    ->name('governance-privacy-assurance-reports.')
    ->group(function () {
        Route::get('/', [GovernancePrivacyAssuranceReportsController::class, 'index'])->name('index');
        Route::get('/create', [GovernancePrivacyAssuranceReportsController::class, 'create'])->name('create');
        Route::post('/', [GovernancePrivacyAssuranceReportsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernancePrivacyAssuranceReportsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernancePrivacyAssuranceReportsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernancePrivacyAssuranceReportsController::class, 'destroy'])->name('destroy');
    });
