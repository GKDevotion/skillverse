<?php

use App\Http\Controllers\PrivacyRequestGovernanceDashboardRecordsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-governance-dashboard-records')->name('privacy_request_governance_dashboard_records.')->group(function () {
    Route::get('/', [PrivacyRequestGovernanceDashboardRecordsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestGovernanceDashboardRecordsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestGovernanceDashboardRecordsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestGovernanceDashboardRecordsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestGovernanceDashboardRecordsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestGovernanceDashboardRecordsController::class, 'destroy'])->name('destroy');
});
