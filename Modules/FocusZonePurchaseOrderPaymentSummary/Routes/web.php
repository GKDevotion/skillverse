<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZonePurchaseOrderPaymentSummary\Http\Controllers\PurchaseOrderPaymentSummaryController;

Route::middleware(['web', 'auth'])->get('/my-focus-zone-purchase-order-payment-summary', [PurchaseOrderPaymentSummaryController::class, 'index'])->name('focus-zone-po-payment-summary.index');
