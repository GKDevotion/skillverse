<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementDisputeQuality\Http\Controllers\StatementDisputeQualityController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-focus-zone-dispute-quality', [StatementDisputeQualityController::class, 'index'])
        ->name('focus-zone.dispute-quality.index');
});
