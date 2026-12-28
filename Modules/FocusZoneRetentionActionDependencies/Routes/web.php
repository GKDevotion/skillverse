<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionActionDependencies\Http\Controllers\RetentionActionDependencyController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-action-dependencies')->name('focus-zone.retention-action-dependencies.')->group(function () {
    Route::get('/', [RetentionActionDependencyController::class, 'index'])->name('index');
    Route::post('/', [RetentionActionDependencyController::class, 'store'])->name('store');
    Route::delete('/{dependency}', [RetentionActionDependencyController::class, 'destroy'])->name('destroy');
});
