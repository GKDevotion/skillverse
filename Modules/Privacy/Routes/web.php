<?php

use Illuminate\Support\Facades\Route;
use Modules\Privacy\Http\Controllers\PrivacyPreferenceController;

Route::middleware(['web', 'auth'])->prefix('privacy')->name('privacy.')->group(function () {
    Route::get('/preferences', [PrivacyPreferenceController::class, 'index'])->name('preferences');
    Route::post('/preferences', [PrivacyPreferenceController::class, 'store'])->name('preferences.store');
});
