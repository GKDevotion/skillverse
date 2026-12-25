<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZonePurchasing\Http\Controllers\FocusZonePurchaseRequestController as C;
Route::middleware(['web','auth'])->prefix('my-focus-zone-purchases')->name('focus-zone-purchases.')->group(function(){
 Route::get('/',[C::class,'index'])->name('index');Route::post('/',[C::class,'store'])->name('store');
 Route::patch('/{purchase}/status',[C::class,'status'])->name('status');Route::delete('/{purchase}',[C::class,'destroy'])->name('destroy');
});
