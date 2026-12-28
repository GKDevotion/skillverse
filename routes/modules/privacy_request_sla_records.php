<?php

use App\Http\Controllers\PrivacyRequestSlaRecordsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-sla-records')->name('privacy_request_sla_records.')->group(function () {
    Route::get('/', [PrivacyRequestSlaRecordsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestSlaRecordsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestSlaRecordsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestSlaRecordsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestSlaRecordsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestSlaRecordsController::class, 'destroy'])->name('destroy');
});
