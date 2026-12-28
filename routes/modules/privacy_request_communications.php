<?php

use App\Http\Controllers\PrivacyRequestCommunicationsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-communications')->name('privacy_request_communications.')->group(function () {
    Route::get('/', [PrivacyRequestCommunicationsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestCommunicationsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestCommunicationsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestCommunicationsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestCommunicationsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestCommunicationsController::class, 'destroy'])->name('destroy');
});
