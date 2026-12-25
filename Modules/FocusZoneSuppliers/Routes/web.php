<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneSuppliers\Http\Controllers\FocusZoneSupplierController as C;
Route::middleware(['web','auth'])->prefix('my-focus-zone-suppliers')->name('focus-zone-suppliers.')->group(function(){
 Route::get('/',[C::class,'index'])->name('index');Route::post('/',[C::class,'store'])->name('store');
 Route::put('/{supplier}',[C::class,'update'])->name('update');Route::patch('/{supplier}/toggle',[C::class,'toggle'])->name('toggle');
 Route::delete('/{supplier}',[C::class,'destroy'])->name('destroy');
});
