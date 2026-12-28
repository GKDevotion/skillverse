<?php

use App\Http\Controllers\GovernanceControlTestsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-control-tests')->name('governance-control-tests.')->group(function () {
    Route::get('/', [GovernanceControlTestsController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceControlTestsController::class, 'create'])->name('create');
    Route::post('/', [GovernanceControlTestsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceControlTestsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceControlTestsController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceControlTestsController::class, 'destroy'])->name('destroy');
});
