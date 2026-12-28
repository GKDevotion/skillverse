<?php

use App\Http\Controllers\GovernanceProcessingRegisterController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-processing-register')
    ->name('governance-processing-register.')
    ->group(function () {
        Route::get('/', [GovernanceProcessingRegisterController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceProcessingRegisterController::class, 'create'])->name('create');
        Route::post('/', [GovernanceProcessingRegisterController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceProcessingRegisterController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceProcessingRegisterController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceProcessingRegisterController::class, 'destroy'])->name('destroy');
    });
