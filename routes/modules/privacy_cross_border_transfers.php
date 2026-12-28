<?php

use App\Http\Controllers\PrivacyCrossBorderTransfersController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-cross-border-transfers')->name('privacy_cross_border_transfers.')->group(function () {
    Route::get('/', [PrivacyCrossBorderTransfersController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyCrossBorderTransfersController::class, 'create'])->name('create');
    Route::post('/', [PrivacyCrossBorderTransfersController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyCrossBorderTransfersController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyCrossBorderTransfersController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyCrossBorderTransfersController::class, 'destroy'])->name('destroy');
});
