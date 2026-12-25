<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZonePurchaseOrders\Http\Controllers\FocusZonePurchaseOrderController as C;
Route::middleware(['web','auth'])->prefix('my-focus-zone-purchase-orders')->name('focus-zone-purchase-orders.')->group(function(){
 Route::get('/',[C::class,'index'])->name('index');Route::post('/',[C::class,'store'])->name('store');
 Route::get('/{order}/print',[C::class,'print'])->name('print');Route::get('/{order}',[C::class,'show'])->name('show');
});
