<?php

use App\Http\Controllers\GovernanceConsentRecordsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-consent-records')
    ->name('governance-consent-records.')
    ->group(function () {
        Route::get('/', [GovernanceConsentRecordsController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceConsentRecordsController::class, 'create'])->name('create');
        Route::post('/', [GovernanceConsentRecordsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceConsentRecordsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceConsentRecordsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceConsentRecordsController::class, 'destroy'])->name('destroy');
    });
