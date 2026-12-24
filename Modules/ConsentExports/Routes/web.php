<?php

use Illuminate\Support\Facades\Route;
use Modules\ConsentExports\Http\Controllers\ConsentEventExportController;

Route::middleware(['web', 'auth'])->prefix('privacy')->name('privacy.')->group(function () {
    Route::get('/consent-history/export.csv', ConsentEventExportController::class)->name('consent-history.export');
});
