<?php

use App\Http\Controllers\GovernancePolicyAttestationsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-policy-attestations')->name('governance-policy-attestations.')->group(function () {
    Route::get('/', [GovernancePolicyAttestationsController::class, 'index'])->name('index');
    Route::get('/create', [GovernancePolicyAttestationsController::class, 'create'])->name('create');
    Route::post('/', [GovernancePolicyAttestationsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernancePolicyAttestationsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernancePolicyAttestationsController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernancePolicyAttestationsController::class, 'destroy'])->name('destroy');
});
