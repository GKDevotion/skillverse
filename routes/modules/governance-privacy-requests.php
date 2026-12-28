<?php

use App\Http\Controllers\GovernancePrivacyRequestsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-privacy-requests')
    ->name('governance-privacy-requests.')
    ->group(function () {
        Route::get('/', [GovernancePrivacyRequestsController::class, 'index'])->name('index');
        Route::get('/create', [GovernancePrivacyRequestsController::class, 'create'])->name('create');
        Route::post('/', [GovernancePrivacyRequestsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernancePrivacyRequestsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernancePrivacyRequestsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernancePrivacyRequestsController::class, 'destroy'])->name('destroy');
    });
