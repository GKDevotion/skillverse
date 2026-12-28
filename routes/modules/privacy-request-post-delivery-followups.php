<?php

use App\Http\Controllers\PrivacyRequestPostDeliveryFollowupController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-post-delivery-followups', PrivacyRequestPostDeliveryFollowupController::class)->names('privacy.request.post.delivery.followups');
});
