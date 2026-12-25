<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZonePurchaseOrderPayments\Http\Controllers\PurchaseOrderPaymentController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-purchase-orders')->name('focus-zone-po-payments.')->group(function () {
    Route::get('{order}/payments', [PurchaseOrderPaymentController::class, 'index'])->name('index');
    Route::post('{order}/payments', [PurchaseOrderPaymentController::class, 'store'])->name('store');
});
Route::middleware(['web', 'auth'])->delete('/my-focus-zone-po-payments/{payment}', [PurchaseOrderPaymentController::class, 'destroy'])->name('focus-zone-po-payments.destroy');
