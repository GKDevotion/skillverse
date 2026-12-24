<?php

use Illuminate\Support\Facades\Route;
use Modules\ConsentWithdrawal\Http\Controllers\ConsentWithdrawalController;

Route::middleware(['web', 'auth'])->prefix('privacy')->name('privacy.')->group(function () {
    Route::post('/withdraw-optional-consent', [ConsentWithdrawalController::class, 'store'])
        ->name('withdraw-optional-consent');
});
