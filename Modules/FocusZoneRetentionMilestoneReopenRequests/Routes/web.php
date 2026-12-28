<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneReopenRequests\Http\Controllers\ReopenRequestController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-reopen-requests')->name('focus-zone.retention.milestone.reopen-requests.')->group(function () {
    Route::get('/', [ReopenRequestController::class, 'index'])->name('index');
    Route::post('/', [ReopenRequestController::class, 'store'])->name('store');
    Route::patch('/{reopenRequest}', [ReopenRequestController::class, 'update'])->name('update');
});
