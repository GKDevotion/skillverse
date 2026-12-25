<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneReceiving\Http\Controllers\FocusZoneReceivingController as C;
Route::middleware(['web','auth'])->prefix('my-focus-zone-receiving')->name('focus-zone-receiving.')->group(function(){
 Route::get('/',[C::class,'index'])->name('index');
 Route::post('/{purchase}/receive',[C::class,'receive'])->name('receive');
});
