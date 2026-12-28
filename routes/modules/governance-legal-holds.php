<?php

use App\Http\Controllers\GovernanceLegalHoldsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-legal-holds')->name('governance-legal-holds.')->group(function () {
    Route::get('/', [GovernanceLegalHoldsController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceLegalHoldsController::class, 'create'])->name('create');
    Route::post('/', [GovernanceLegalHoldsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceLegalHoldsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceLegalHoldsController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceLegalHoldsController::class, 'destroy'])->name('destroy');
});
