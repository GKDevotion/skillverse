<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneDisputeLegalHolds\Http\Controllers\DisputeLegalHoldController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-focus-zone-dispute-legal-holds', [DisputeLegalHoldController::class, 'index'])
        ->name('focus-zone.dispute-legal-holds.index');
    Route::post('/my-focus-zone-dispute-archive/{archive}/legal-holds', [DisputeLegalHoldController::class, 'store'])
        ->whereNumber('archive')->name('focus-zone.dispute-legal-holds.store');
    Route::put('/my-focus-zone-dispute-legal-holds/{hold}/release', [DisputeLegalHoldController::class, 'release'])
        ->whereNumber('hold')->name('focus-zone.dispute-legal-holds.release');
});
