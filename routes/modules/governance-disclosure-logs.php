<?php

use App\Http\Controllers\GovernanceDisclosureLogsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-disclosure-logs')
    ->name('governance-disclosure-logs.')
    ->group(function () {
        Route::get('/', [GovernanceDisclosureLogsController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceDisclosureLogsController::class, 'create'])->name('create');
        Route::post('/', [GovernanceDisclosureLogsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceDisclosureLogsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceDisclosureLogsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceDisclosureLogsController::class, 'destroy'])->name('destroy');
    });
