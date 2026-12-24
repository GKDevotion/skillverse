<?php

use Illuminate\Support\Facades\Route;
use Modules\PrivacyHistory\Http\Controllers\ConsentHistoryController;

Route::middleware(['web', 'auth'])->prefix('privacy')->name('privacy.')->group(function () {
    Route::get('/consent-history', [ConsentHistoryController::class, 'index'])->name('consent-history');
});
