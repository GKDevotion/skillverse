<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneDisputeArchive\Http\Controllers\StatementDisputeArchiveController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-focus-zone-dispute-archive', [StatementDisputeArchiveController::class, 'index'])
        ->name('focus-zone.dispute-archive.index');
    Route::post('/my-focus-zone-statement-disputes/{case}/archive', [StatementDisputeArchiveController::class, 'store'])
        ->whereNumber('case')->name('focus-zone.dispute-archive.store');
    Route::put('/my-focus-zone-dispute-archive/{archive}/restore', [StatementDisputeArchiveController::class, 'restore'])
        ->whereNumber('archive')->name('focus-zone.dispute-archive.restore');
});
