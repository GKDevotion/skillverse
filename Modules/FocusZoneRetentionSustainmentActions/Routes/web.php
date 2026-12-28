<?php

use App\Http\Controllers\RetentionSustainmentActionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-sustainment-actions')
    ->name('focus-zone-retention-sustainment-actions.')
    ->group(function () {
        Route::get('/', [RetentionSustainmentActionController::class, 'index'])->name('index');
        Route::post('/', [RetentionSustainmentActionController::class, 'store'])->name('store');
        Route::put('/{action}', [RetentionSustainmentActionController::class, 'update'])->name('update');
        Route::delete('/{action}', [RetentionSustainmentActionController::class, 'destroy'])->name('destroy');
    });
