<?php

use App\Http\Controllers\PrivacyRequestExceptionsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-exceptions')->name('privacy_request_exceptions.')->group(function () {
    Route::get('/', [PrivacyRequestExceptionsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestExceptionsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestExceptionsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestExceptionsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestExceptionsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestExceptionsController::class, 'destroy'])->name('destroy');
});
