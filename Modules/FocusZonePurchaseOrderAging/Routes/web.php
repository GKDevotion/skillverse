<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZonePurchaseOrderAging\Http\Controllers\PurchaseOrderAgingController;
Route::middleware(['web','auth'])->get('/my-focus-zone-purchase-order-aging',[PurchaseOrderAgingController::class,'index'])->name('focus-zone-po-aging.index');
