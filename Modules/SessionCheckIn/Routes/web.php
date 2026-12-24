<?php

use Illuminate\Support\Facades\Route;
use Modules\SessionCheckIn\Http\Controllers\SessionCheckInController;

Route::middleware(['web', 'auth'])->prefix('session-checkin')->name('session-checkin.')->group(function () {
    Route::post('/{booking}/issue', [SessionCheckInController::class, 'issue'])->name('issue');
    Route::post('/{booking}/enter', [SessionCheckInController::class, 'enter'])->name('enter');
});
