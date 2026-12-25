<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneQuoteDecisions\Http\Controllers\FocusZoneQuoteDecisionController as C;
Route::middleware(['web','auth'])->prefix('my-focus-zone-quote-decisions')->name('focus-zone-quote-decisions.')->group(function(){
 Route::get('/',[C::class,'index'])->name('index');Route::patch('/{quote}',[C::class,'decide'])->name('decide');
});
