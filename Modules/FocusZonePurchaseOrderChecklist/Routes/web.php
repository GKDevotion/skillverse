<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZonePurchaseOrderChecklist\Http\Controllers\FocusZonePurchaseOrderChecklistController as C;
Route::middleware(['web','auth'])->prefix('my-focus-zone-purchase-orders/{order}/checklist')->name('focus-zone-purchase-order-checklist.')->group(function(){
 Route::get('/',[C::class,'index'])->name('index');Route::patch('/{item}',[C::class,'update'])->name('update');
});
