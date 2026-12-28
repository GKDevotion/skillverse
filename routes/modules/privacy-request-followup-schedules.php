<?php
use App\Http\Controllers\PrivacyRequestFollowupScheduleController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function () {
    Route::resource('privacy-request-followup-schedules', PrivacyRequestFollowupScheduleController::class)->names('privacy.request.followup.schedules');
});
