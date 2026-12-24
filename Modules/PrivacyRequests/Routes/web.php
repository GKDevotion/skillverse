<?php

use Illuminate\Support\Facades\Route;
use Modules\PrivacyRequests\Http\Controllers\PrivacyRequestController;

Route::middleware(['web', 'auth'])->prefix('privacy')->name('privacy.requests.')->group(function () {
    Route::get('/requests', [PrivacyRequestController::class, 'index'])->name('index');
    Route::post('/requests', [PrivacyRequestController::class, 'store'])->name('store');
});
