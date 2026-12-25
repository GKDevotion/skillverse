<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneSupplierInvoices\Http\Controllers\SupplierInvoiceController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-supplier-invoices')->name('focus-zone-supplier-invoices.')->group(function () {
    Route::get('/',[SupplierInvoiceController::class,'index'])->name('index');
    Route::get('/create',[SupplierInvoiceController::class,'create'])->name('create');
    Route::post('/',[SupplierInvoiceController::class,'store'])->name('store');
    Route::get('/{invoice}',[SupplierInvoiceController::class,'show'])->name('show');
    Route::patch('/{invoice}',[SupplierInvoiceController::class,'update'])->name('update');
});
