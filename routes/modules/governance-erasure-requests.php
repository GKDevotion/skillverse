<?php

use App\Http\Controllers\GovernanceErasureRequestsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-erasure-requests')
    ->name('governance-erasure-requests.')
    ->group(function () {
        Route::get('/', [GovernanceErasureRequestsController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceErasureRequestsController::class, 'create'])->name('create');
        Route::post('/', [GovernanceErasureRequestsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceErasureRequestsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceErasureRequestsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceErasureRequestsController::class, 'destroy'])->name('destroy');
    });
