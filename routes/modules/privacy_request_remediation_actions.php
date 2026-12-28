<?php

use App\Http\Controllers\PrivacyRequestRemediationActionsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-remediation-actions')->name('privacy_request_remediation_actions.')->group(function () {
    Route::get('/', [PrivacyRequestRemediationActionsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestRemediationActionsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestRemediationActionsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestRemediationActionsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestRemediationActionsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestRemediationActionsController::class, 'destroy'])->name('destroy');
});
