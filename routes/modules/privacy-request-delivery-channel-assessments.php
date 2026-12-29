<?php
use App\Http\Controllers\PrivacyRequestDeliveryChannelAssessmentController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function() { Route::resource('privacy-request-delivery-channel-assessments',PrivacyRequestDeliveryChannelAssessmentController::class)->names('privacy.request.delivery.channel.assessments'); });
