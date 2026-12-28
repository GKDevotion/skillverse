<?php
use App\Http\Controllers\PrivacyRequestReconciliationRecordController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function () {
    Route::resource('privacy-request-reconciliation-records', PrivacyRequestReconciliationRecordController::class)->names('privacy.request.reconciliation.records');
});
