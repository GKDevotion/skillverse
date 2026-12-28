<?php

use App\Http\Controllers\PrivacyNoticeDeliveryLogsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-notice-delivery-logs')->name('privacy_notice_delivery_logs.')->group(function () {
    Route::get('/', [PrivacyNoticeDeliveryLogsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyNoticeDeliveryLogsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyNoticeDeliveryLogsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyNoticeDeliveryLogsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyNoticeDeliveryLogsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyNoticeDeliveryLogsController::class, 'destroy'])->name('destroy');
});
