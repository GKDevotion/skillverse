<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneInvoicePaymentAllocations\Http\Controllers\InvoicePaymentAllocationController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-supplier-invoices/{invoice}/payment-allocations')->name('focus-zone-invoice-payment-allocations.')->group(function () {
    Route::get('/',[InvoicePaymentAllocationController::class,'index'])->name('index');
    Route::post('/',[InvoicePaymentAllocationController::class,'store'])->name('store');
    Route::delete('/{allocation}',[InvoicePaymentAllocationController::class,'destroy'])->name('destroy');
});
