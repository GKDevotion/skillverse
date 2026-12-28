<?php

use App\Http\Controllers\GovernanceDataPortabilityController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-data-portability')
    ->name('governance-data-portability.')
    ->group(function () {
        Route::get('/', [GovernanceDataPortabilityController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceDataPortabilityController::class, 'create'])->name('create');
        Route::post('/', [GovernanceDataPortabilityController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceDataPortabilityController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceDataPortabilityController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceDataPortabilityController::class, 'destroy'])->name('destroy');
    });
