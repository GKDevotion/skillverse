<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZonePurchaseOrderStatusHistory\Http\Controllers\PurchaseOrderStatusHistoryController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-purchase-orders')->name('focus-zone-po-status-history.')->group(function () {
    Route::get('{order}/status-history', [PurchaseOrderStatusHistoryController::class, 'index'])->name('index');
    Route::post('{order}/status-history', [PurchaseOrderStatusHistoryController::class, 'store'])->name('store');
});
