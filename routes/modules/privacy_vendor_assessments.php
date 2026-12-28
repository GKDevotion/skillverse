<?php

use App\Http\Controllers\PrivacyVendorAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-vendor-assessments')->name('privacy_vendor_assessments.')->group(function () {
    Route::get('/', [PrivacyVendorAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyVendorAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyVendorAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyVendorAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyVendorAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyVendorAssessmentsController::class, 'destroy'])->name('destroy');
});
