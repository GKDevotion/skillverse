<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStocktake\Http\Controllers\FocusZoneStocktakeController as C;
Route::middleware(['web','auth'])->prefix('my-focus-zone-stocktakes')->name('focus-zone-stocktake.')->group(function(){
 Route::get('/',[C::class,'index'])->name('index');Route::post('/',[C::class,'store'])->name('store');
 Route::get('/{stocktake}',[C::class,'show'])->name('show');
 Route::put('/{stocktake}/lines/{line}',[C::class,'updateLine'])->name('line.update');
 Route::post('/{stocktake}/apply',[C::class,'apply'])->name('apply');
});
