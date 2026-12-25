<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZonePaymentReceipts\Http\Controllers\PaymentReceiptController;
Route::middleware(['web','auth'])->get('/my-focus-zone-payments/{payment}/receipt',[PaymentReceiptController::class,'show'])->name('focus-zone-payment-receipts.show');
