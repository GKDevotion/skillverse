<?php

use App\Http\Controllers\GovernanceRestrictionRequestsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-restriction-requests')
    ->name('governance-restriction-requests.')
    ->group(function () {
        Route::get('/', [GovernanceRestrictionRequestsController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceRestrictionRequestsController::class, 'create'])->name('create');
        Route::post('/', [GovernanceRestrictionRequestsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceRestrictionRequestsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceRestrictionRequestsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceRestrictionRequestsController::class, 'destroy'])->name('destroy');
    });
