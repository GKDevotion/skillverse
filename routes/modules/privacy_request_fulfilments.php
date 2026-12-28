<?php

use App\Http\Controllers\PrivacyRequestFulfilmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-fulfilments')->name('privacy_request_fulfilments.')->group(function () {
    Route::get('/', [PrivacyRequestFulfilmentsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestFulfilmentsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestFulfilmentsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestFulfilmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestFulfilmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestFulfilmentsController::class, 'destroy'])->name('destroy');
});
