<?php

use App\Http\Controllers\PrivacyNoticeRegistersController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-notice-registers')->name('privacy_notice_registers.')->group(function () {
    Route::get('/', [PrivacyNoticeRegistersController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyNoticeRegistersController::class, 'create'])->name('create');
    Route::post('/', [PrivacyNoticeRegistersController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyNoticeRegistersController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyNoticeRegistersController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyNoticeRegistersController::class, 'destroy'])->name('destroy');
});
