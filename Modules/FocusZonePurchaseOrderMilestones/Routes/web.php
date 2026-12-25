<?php
use Illuminate\Support\Facades\Route;use Modules\FocusZonePurchaseOrderMilestones\Http\Controllers\FocusZonePurchaseOrderMilestoneController as C;
Route::middleware(['web','auth'])->prefix('my-focus-zone-purchase-orders/{order}/milestones')->name('focus-zone-purchase-order-milestones.')->group(function(){Route::get('/',[C::class,'index'])->name('index');Route::post('/',[C::class,'store'])->name('store');Route::patch('/{milestone}/complete',[C::class,'complete'])->name('complete');Route::delete('/{milestone}',[C::class,'destroy'])->name('destroy');});
