<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZonePaymentReconciliation\Http\Controllers\PaymentReconciliationController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-payment-reconciliation')->name('focus-zone-payment-reconciliation.')->group(function () {
    Route::get('/', [PaymentReconciliationController::class,'index'])->name('index');
    Route::post('/{payment}', [PaymentReconciliationController::class,'store'])->name('store');
});
