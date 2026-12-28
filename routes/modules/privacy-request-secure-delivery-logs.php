<?php
use App\Http\Controllers\PrivacyRequestSecureDeliveryLogController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function () {
    Route::resource('privacy-request-secure-delivery-logs', PrivacyRequestSecureDeliveryLogController::class)->names('privacy.request.secure.delivery.logs');
});
