<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZonePurchaseOrderChanges\Http\Controllers\FocusZonePurchaseOrderChangeController as C;
Route::middleware(['web','auth'])->prefix('my-focus-zone-purchase-orders/{order}/changes')->name('focus-zone-purchase-order-changes.')->group(function(){
 Route::get('/',[C::class,'index'])->name('index'); Route::post('/',[C::class,'store'])->name('store');
});
