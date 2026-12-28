<?php

use App\Http\Controllers\GovernanceDataSharingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-data-sharing')
    ->name('governance-data-sharing.')
    ->group(function () {
        Route::get('/', [GovernanceDataSharingController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceDataSharingController::class, 'create'])->name('create');
        Route::post('/', [GovernanceDataSharingController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceDataSharingController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceDataSharingController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceDataSharingController::class, 'destroy'])->name('destroy');
    });
