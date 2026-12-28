<?php

use App\Http\Controllers\GovernancePrivacyMetricsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-privacy-metrics')
    ->name('governance-privacy-metrics.')
    ->group(function () {
        Route::get('/', [GovernancePrivacyMetricsController::class, 'index'])->name('index');
        Route::get('/create', [GovernancePrivacyMetricsController::class, 'create'])->name('create');
        Route::post('/', [GovernancePrivacyMetricsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernancePrivacyMetricsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernancePrivacyMetricsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernancePrivacyMetricsController::class, 'destroy'])->name('destroy');
    });
