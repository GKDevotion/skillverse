<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneDisputeSlaPolicies\Http\Controllers\DisputeSlaPolicyController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-dispute-sla-policies')->name('focus-zone-dispute-sla-policies.')->group(function(){
 Route::get('/',[DisputeSlaPolicyController::class,'index'])->name('index');
 Route::post('/',[DisputeSlaPolicyController::class,'store'])->name('store');
 Route::put('/{policy}',[DisputeSlaPolicyController::class,'update'])->name('update');
 Route::delete('/{policy}',[DisputeSlaPolicyController::class,'destroy'])->name('destroy');
});
