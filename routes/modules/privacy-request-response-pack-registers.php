<?php
use App\Http\Controllers\PrivacyRequestResponsePackRegisterController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-response-pack-registers', PrivacyRequestResponsePackRegisterController::class)->names('privacy.request.response.pack.registers');
});
