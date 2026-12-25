<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementDisputeReopenRequests\Http\Controllers\StatementDisputeReopenRequestController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-focus-zone-dispute-reopen-requests', [StatementDisputeReopenRequestController::class, 'index'])
        ->name('focus-zone.dispute-reopen-requests.index');
    Route::post('/my-focus-zone-statement-disputes/{case}/reopen-request', [StatementDisputeReopenRequestController::class, 'store'])
        ->whereNumber('case')->name('focus-zone.dispute-reopen-requests.store');
    Route::put('/my-focus-zone-dispute-reopen-requests/{reopenRequest}/decision', [StatementDisputeReopenRequestController::class, 'decide'])
        ->whereNumber('reopenRequest')->name('focus-zone.dispute-reopen-requests.decide');
});
