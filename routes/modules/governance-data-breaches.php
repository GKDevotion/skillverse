<?php

use App\Http\Controllers\GovernanceDataBreachesController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-data-breaches')
    ->name('governance-data-breaches.')
    ->group(function () {
        Route::get('/', [GovernanceDataBreachesController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceDataBreachesController::class, 'create'])->name('create');
        Route::post('/', [GovernanceDataBreachesController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceDataBreachesController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceDataBreachesController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceDataBreachesController::class, 'destroy'])->name('destroy');
    });
