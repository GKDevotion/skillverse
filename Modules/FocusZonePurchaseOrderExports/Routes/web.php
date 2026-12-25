<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZonePurchaseOrderExports\Http\Controllers\FocusZonePurchaseOrderExportController as C;
Route::middleware(['web','auth'])->get('/my-focus-zone-purchase-orders/export',[C::class,'index'])->name('focus-zone-purchase-orders.export');
