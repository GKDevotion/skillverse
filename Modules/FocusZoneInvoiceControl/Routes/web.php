<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneInvoiceControl\Http\Controllers\InvoiceControlController;
Route::middleware(['web','auth'])->get('/my-focus-zone-invoice-control',[InvoiceControlController::class,'index'])->name('focus-zone-invoice-control.index');
