<?php
use App\Http\Controllers\PrivacyRequestReopeningRecordController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function () {
    Route::resource('privacy-request-reopening-records', PrivacyRequestReopeningRecordController::class)->names('privacy.request.reopening.records');
});
