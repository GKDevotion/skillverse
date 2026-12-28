<?php

use App\Http\Controllers\PrivacyRequestBacklogRecordsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-backlog-records')->name('privacy_request_backlog_records.')->group(function () {
    Route::get('/', [PrivacyRequestBacklogRecordsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestBacklogRecordsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestBacklogRecordsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestBacklogRecordsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestBacklogRecordsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestBacklogRecordsController::class, 'destroy'])->name('destroy');
});
