<?php

use App\Http\Controllers\GovernanceRiskController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-risks')
    ->name('focus-zone-retention-governance-risks.')
    ->group(function () {
        Route::get('/', [GovernanceRiskController::class, 'index'])->name('index');
        Route::post('/', [GovernanceRiskController::class, 'store'])->name('store');
        Route::put('/{risk}', [GovernanceRiskController::class, 'update'])->name('update');
    });
