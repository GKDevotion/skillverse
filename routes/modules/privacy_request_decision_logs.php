<?php

use App\Http\Controllers\PrivacyRequestDecisionLogsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-decision-logs')->name('privacy_request_decision_logs.')->group(function () {
    Route::get('/', [PrivacyRequestDecisionLogsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestDecisionLogsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestDecisionLogsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestDecisionLogsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestDecisionLogsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestDecisionLogsController::class, 'destroy'])->name('destroy');
});
