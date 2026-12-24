<?php

use Illuminate\Support\Facades\Route;
use Modules\Referrals\Http\Controllers\ReferralController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-referrals', [ReferralController::class, 'index'])->name('referrals.index');
});
