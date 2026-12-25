<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneSupplierQuotes\Http\Controllers\FocusZoneSupplierQuoteController as C;
Route::middleware(['web','auth'])->prefix('my-focus-zone-supplier-quotes')->name('focus-zone-supplier-quotes.')->group(function(){
 Route::get('/',[C::class,'index'])->name('index');Route::post('/',[C::class,'store'])->name('store');
 Route::put('/{quote}',[C::class,'update'])->name('update');Route::delete('/{quote}',[C::class,'destroy'])->name('destroy');
});
