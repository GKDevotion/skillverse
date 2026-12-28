<?php

use App\Http\Controllers\GovernanceDataCorrectionsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-data-corrections')
    ->name('governance-data-corrections.')
    ->group(function () {
        Route::get('/', [GovernanceDataCorrectionsController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceDataCorrectionsController::class, 'create'])->name('create');
        Route::post('/', [GovernanceDataCorrectionsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceDataCorrectionsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceDataCorrectionsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceDataCorrectionsController::class, 'destroy'])->name('destroy');
    });
