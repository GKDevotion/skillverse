<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneSupplierInvoiceLines\Http\Controllers\SupplierInvoiceLineController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-supplier-invoices/{invoice}/lines')->name('focus-zone-supplier-invoice-lines.')->group(function () {
    Route::get('/',[SupplierInvoiceLineController::class,'index'])->name('index');
    Route::post('/',[SupplierInvoiceLineController::class,'store'])->name('store');
    Route::delete('/{line}',[SupplierInvoiceLineController::class,'destroy'])->name('destroy');
});
