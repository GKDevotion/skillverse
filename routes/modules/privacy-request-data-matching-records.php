<?php
use App\Http\Controllers\PrivacyRequestDataMatchingRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-data-matching-records', PrivacyRequestDataMatchingRecordController::class)->names('privacy.request.data.matching.records');
});
