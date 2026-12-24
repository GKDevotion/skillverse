<?php

use Illuminate\Support\Facades\Route;
use Modules\PrivacyAdmin\Http\Controllers\PrivacyAdminController;

Route::middleware(['web', 'auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/privacy-requests', [PrivacyAdminController::class, 'index'])->name('privacy-requests.index');
    Route::patch('/privacy-requests/{privacyRequest}', [PrivacyAdminController::class, 'update'])->name('privacy-requests.update');
});
