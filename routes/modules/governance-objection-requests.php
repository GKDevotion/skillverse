<?php

use App\Http\Controllers\GovernanceObjectionRequestsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-objection-requests')
    ->name('governance-objection-requests.')
    ->group(function () {
        Route::get('/', [GovernanceObjectionRequestsController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceObjectionRequestsController::class, 'create'])->name('create');
        Route::post('/', [GovernanceObjectionRequestsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceObjectionRequestsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceObjectionRequestsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceObjectionRequestsController::class, 'destroy'])->name('destroy');
    });
