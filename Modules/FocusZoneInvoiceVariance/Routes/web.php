<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneInvoiceVariance\Http\Controllers\InvoiceVarianceController;
Route::middleware(['web','auth'])->get('/my-focus-zone-invoice-variance',[InvoiceVarianceController::class,'index'])->name('focus-zone-invoice-variance.index');
