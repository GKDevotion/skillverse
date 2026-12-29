<?php
use App\Http\Controllers\PrivacyRequestDisclosureScheduleController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function() { Route::resource('privacy-request-disclosure-schedules',PrivacyRequestDisclosureScheduleController::class)->names('privacy.request.disclosure.schedules'); });
