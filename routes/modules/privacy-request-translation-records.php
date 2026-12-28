<?php
use App\Http\Controllers\PrivacyRequestTranslationRecordController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function () {
    Route::resource('privacy-request-translation-records', PrivacyRequestTranslationRecordController::class)->names('privacy.request.translation.records');
});
