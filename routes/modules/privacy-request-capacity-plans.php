<?php

use App\Http\Controllers\PrivacyRequestCapacityPlanController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-capacity-plans', PrivacyRequestCapacityPlanController::class)
        ->names('privacy.request.capacity.plans');
});
