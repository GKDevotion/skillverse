<?php

use App\Http\Controllers\GovernanceRetentionSchedulesController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-retention-schedules')->name('governance-retention-schedules.')->group(function () {
    Route::get('/', [GovernanceRetentionSchedulesController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceRetentionSchedulesController::class, 'create'])->name('create');
    Route::post('/', [GovernanceRetentionSchedulesController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceRetentionSchedulesController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceRetentionSchedulesController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceRetentionSchedulesController::class, 'destroy'])->name('destroy');
});
