<?php

use Illuminate\Support\Facades\Route;
use Modules\Certificates\Http\Controllers\CertificateController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/my-certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');
});

Route::get('/verify-certificate/{code}', [CertificateController::class, 'verify'])
    ->whereAlphaNumeric('code')->name('certificates.verify');
