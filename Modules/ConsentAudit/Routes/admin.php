<?php

use Illuminate\Support\Facades\Route;
use Modules\ConsentAudit\Http\Controllers\ConsentAuditController;

Route::middleware(['web', 'auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/consent-audit', [ConsentAuditController::class, 'index'])->name('consent-audit');
});
