<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneSupplierInvoiceHistory\Http\Controllers\SupplierInvoiceHistoryController;
Route::middleware(['web','auth'])->get('/my-focus-zone-supplier-invoices/{invoice}/history',[SupplierInvoiceHistoryController::class,'index'])->name('focus-zone-supplier-invoice-history.index');
