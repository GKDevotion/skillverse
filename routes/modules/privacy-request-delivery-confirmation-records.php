<?php

use App\Http\Controllers\PrivacyRequestDeliveryConfirmationRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-delivery-confirmation-records', PrivacyRequestDeliveryConfirmationRecordController::class)->names('privacy.request.delivery.confirmation.records');
});
