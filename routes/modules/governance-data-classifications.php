<?php

use App\Http\Controllers\GovernanceDataClassificationsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-data-classifications')
    ->name('governance-data-classifications.')
    ->group(function () {
        Route::get('/', [GovernanceDataClassificationsController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceDataClassificationsController::class, 'create'])->name('create');
        Route::post('/', [GovernanceDataClassificationsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceDataClassificationsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceDataClassificationsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceDataClassificationsController::class, 'destroy'])->name('destroy');
    });
