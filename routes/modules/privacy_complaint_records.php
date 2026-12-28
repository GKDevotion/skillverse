<?php

use App\Http\Controllers\PrivacyComplaintRecordsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-complaint-records')->name('privacy_complaint_records.')->group(function () {
    Route::get('/', [PrivacyComplaintRecordsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyComplaintRecordsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyComplaintRecordsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyComplaintRecordsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyComplaintRecordsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyComplaintRecordsController::class, 'destroy'])->name('destroy');
});
