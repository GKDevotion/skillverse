<?php

use App\Http\Controllers\GovernanceDataInventoryController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-data-inventory')
    ->name('governance-data-inventory.')
    ->group(function () {
        Route::get('/', [GovernanceDataInventoryController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceDataInventoryController::class, 'create'])->name('create');
        Route::post('/', [GovernanceDataInventoryController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceDataInventoryController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceDataInventoryController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceDataInventoryController::class, 'destroy'])->name('destroy');
    });
