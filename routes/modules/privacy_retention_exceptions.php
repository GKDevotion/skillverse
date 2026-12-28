<?php

use App\Http\Controllers\PrivacyRetentionExceptionsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-retention-exceptions')->name('privacy_retention_exceptions.')->group(function () {
    Route::get('/', [PrivacyRetentionExceptionsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRetentionExceptionsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRetentionExceptionsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRetentionExceptionsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRetentionExceptionsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRetentionExceptionsController::class, 'destroy'])->name('destroy');
});
