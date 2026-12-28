<?php

use App\Http\Controllers\PrivacyPreferenceRecordsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-preference-records')->name('privacy_preference_records.')->group(function () {
    Route::get('/', [PrivacyPreferenceRecordsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyPreferenceRecordsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyPreferenceRecordsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyPreferenceRecordsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyPreferenceRecordsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyPreferenceRecordsController::class, 'destroy'])->name('destroy');
});
