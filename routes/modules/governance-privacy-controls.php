<?php

use App\Http\Controllers\GovernancePrivacyControlsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-privacy-controls')
    ->name('governance-privacy-controls.')
    ->group(function () {
        Route::get('/', [GovernancePrivacyControlsController::class, 'index'])->name('index');
        Route::get('/create', [GovernancePrivacyControlsController::class, 'create'])->name('create');
        Route::post('/', [GovernancePrivacyControlsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernancePrivacyControlsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernancePrivacyControlsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernancePrivacyControlsController::class, 'destroy'])->name('destroy');
    });
