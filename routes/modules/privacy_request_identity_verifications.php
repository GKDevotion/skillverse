<?php

use App\Http\Controllers\PrivacyRequestIdentityVerificationsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-identity-verifications')->name('privacy_request_identity_verifications.')->group(function () {
    Route::get('/', [PrivacyRequestIdentityVerificationsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestIdentityVerificationsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestIdentityVerificationsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestIdentityVerificationsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestIdentityVerificationsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestIdentityVerificationsController::class, 'destroy'])->name('destroy');
});
