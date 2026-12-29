<?php
use App\Http\Controllers\PrivacyRequestResponseVersionRegisterController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function() { Route::resource('privacy-request-response-version-registers',PrivacyRequestResponseVersionRegisterController::class)->names('privacy.request.response.version.registers'); });
