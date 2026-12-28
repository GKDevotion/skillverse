<?php

use App\Http\Controllers\PrivacyConsentWithdrawalsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-consent-withdrawals')->name('privacy_consent_withdrawals.')->group(function () {
    Route::get('/', [PrivacyConsentWithdrawalsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyConsentWithdrawalsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyConsentWithdrawalsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyConsentWithdrawalsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyConsentWithdrawalsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyConsentWithdrawalsController::class, 'destroy'])->name('destroy');
});
