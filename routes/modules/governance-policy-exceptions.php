<?php

use App\Http\Controllers\GovernancePolicyExceptionsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-policy-exceptions')->name('governance-policy-exceptions.')->group(function () {
    Route::get('/', [GovernancePolicyExceptionsController::class, 'index'])->name('index');
    Route::get('/create', [GovernancePolicyExceptionsController::class, 'create'])->name('create');
    Route::post('/', [GovernancePolicyExceptionsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernancePolicyExceptionsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernancePolicyExceptionsController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernancePolicyExceptionsController::class, 'destroy'])->name('destroy');
});
