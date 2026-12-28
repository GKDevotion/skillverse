<?php

use App\Http\Controllers\RetentionClosureCommunicationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-closure-communications')
    ->name('focus-zone-retention-closure-communications.')
    ->group(function () {
        Route::get('/', [RetentionClosureCommunicationController::class, 'index'])->name('index');
        Route::post('/', [RetentionClosureCommunicationController::class, 'store'])->name('store');
        Route::put('/{communication}', [RetentionClosureCommunicationController::class, 'update'])->name('update');
        Route::delete('/{communication}', [RetentionClosureCommunicationController::class, 'destroy'])->name('destroy');
    });
