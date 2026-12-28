<?php

use App\Http\Controllers\GovernanceWaiverRequestsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-waiver-requests')->name('governance-waiver-requests.')->group(function () {
    Route::get('/', [GovernanceWaiverRequestsController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceWaiverRequestsController::class, 'create'])->name('create');
    Route::post('/', [GovernanceWaiverRequestsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceWaiverRequestsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceWaiverRequestsController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceWaiverRequestsController::class, 'destroy'])->name('destroy');
});
