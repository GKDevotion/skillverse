<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneInventory\Http\Controllers\FocusZoneInventoryController as C;
Route::middleware(['web','auth'])->prefix('my-focus-zone-inventory')->name('focus-zone-inventory.')->group(function(){
 Route::get('/',[C::class,'index'])->name('index'); Route::post('/items',[C::class,'store'])->name('store');
 Route::post('/items/{item}/movement',[C::class,'movement'])->name('movement');
 Route::patch('/items/{item}/toggle',[C::class,'toggle'])->name('toggle'); Route::delete('/items/{item}',[C::class,'destroy'])->name('destroy');
});
