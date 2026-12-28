<?php

use App\Http\Controllers\GovernanceExceptionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-exceptions')
    ->name('focus-zone-retention-governance-exceptions.')
    ->group(function () {
        Route::get('/', [GovernanceExceptionController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceExceptionController::class, 'create'])->name('create');
        Route::post('/', [GovernanceExceptionController::class, 'store'])->name('store');
        Route::put('/{exception}', [GovernanceExceptionController::class, 'update'])->name('update');
    });
