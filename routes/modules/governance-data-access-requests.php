<?php

use App\Http\Controllers\GovernanceDataAccessRequestsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-data-access-requests')
    ->name('governance-data-access-requests.')
    ->group(function () {
        Route::get('/', [GovernanceDataAccessRequestsController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceDataAccessRequestsController::class, 'create'])->name('create');
        Route::post('/', [GovernanceDataAccessRequestsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceDataAccessRequestsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceDataAccessRequestsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceDataAccessRequestsController::class, 'destroy'])->name('destroy');
    });
