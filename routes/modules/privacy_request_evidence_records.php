<?php

use App\Http\Controllers\PrivacyRequestEvidenceRecordsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-evidence-records')->name('privacy_request_evidence_records.')->group(function () {
    Route::get('/', [PrivacyRequestEvidenceRecordsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestEvidenceRecordsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestEvidenceRecordsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestEvidenceRecordsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestEvidenceRecordsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestEvidenceRecordsController::class, 'destroy'])->name('destroy');
});
