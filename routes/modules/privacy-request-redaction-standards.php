<?php
use App\Http\Controllers\PrivacyRequestRedactionStandardController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function() { Route::resource('privacy-request-redaction-standards',PrivacyRequestRedactionStandardController::class)->names('privacy.request.redaction.standards'); });
