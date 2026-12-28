<?php
use App\Http\Controllers\PrivacyRequestWorkloadAllocationController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function () {
    Route::resource('privacy-request-workload-allocations', PrivacyRequestWorkloadAllocationController::class)->names('privacy.request.workload.allocations');
});
