<?php

use App\Http\Controllers\PrivacyCookieConsentReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-cookie-consent-reviews')->name('privacy_cookie_consent_reviews.')->group(function () {
    Route::get('/', [PrivacyCookieConsentReviewsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyCookieConsentReviewsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyCookieConsentReviewsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyCookieConsentReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyCookieConsentReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyCookieConsentReviewsController::class, 'destroy'])->name('destroy');
});
