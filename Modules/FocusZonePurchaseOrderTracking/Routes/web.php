<?php
use Illuminate\Support\Facades\Route;use Modules\FocusZonePurchaseOrderTracking\Http\Controllers\FocusZonePurchaseOrderTrackingController as C;
Route::middleware(['web','auth'])->get('/my-focus-zone-purchase-order-tracking',[C::class,'index'])->name('focus-zone-purchase-order-tracking.index');
