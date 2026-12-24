<?php

use Illuminate\Support\Facades\Route;
use Modules\PrivacyExports\Http\Controllers\PrivacyRequestExportController;

Route::middleware(['web', 'auth'])->prefix('privacy')->name('privacy.')->group(function () {
    Route::get('/requests/export.csv', PrivacyRequestExportController::class)->name('requests.export');
});
