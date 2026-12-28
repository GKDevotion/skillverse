<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceSignoffController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-signoffs')->name('focus-zone-retention-governance-signoffs.')->group(function () {
    Route::get('/', [GovernanceSignoffController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceSignoffController::class, 'create'])->name('create');
    Route::post('/', [GovernanceSignoffController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceSignoffController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceSignoffController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceSignoffController::class, 'destroy'])->name('destroy');
});
