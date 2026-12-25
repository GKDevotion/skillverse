<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneAdjustedInvoiceBalances\Http\Controllers\AdjustedInvoiceBalanceController;
Route::middleware(['web','auth'])->get('/my-focus-zone-adjusted-invoice-balances',[AdjustedInvoiceBalanceController::class,'index'])->name('focus-zone-adjusted-invoice-balances.index');
