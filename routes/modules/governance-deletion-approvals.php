<?php

use App\Http\Controllers\GovernanceDeletionApprovalsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-deletion-approvals')->name('governance-deletion-approvals.')->group(function () {
    Route::get('/', [GovernanceDeletionApprovalsController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceDeletionApprovalsController::class, 'create'])->name('create');
    Route::post('/', [GovernanceDeletionApprovalsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceDeletionApprovalsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceDeletionApprovalsController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceDeletionApprovalsController::class, 'destroy'])->name('destroy');
});
