<?php

use App\Http\Controllers\RetentionSustainmentCheckpointController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-sustainment-checkpoints')
    ->name('focus-zone-retention-sustainment-checkpoints.')
    ->group(function () {
        Route::get('/', [RetentionSustainmentCheckpointController::class, 'index'])->name('index');
        Route::post('/', [RetentionSustainmentCheckpointController::class, 'store'])->name('store');
        Route::put('/{checkpoint}', [RetentionSustainmentCheckpointController::class, 'update'])->name('update');
        Route::delete('/{checkpoint}', [RetentionSustainmentCheckpointController::class, 'destroy'])->name('destroy');
    });
