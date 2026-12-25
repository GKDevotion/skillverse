<?php
use Illuminate\Support\Facades\Route;
use Modules\ZoneMaintenance\Http\Controllers\ZoneMaintenanceController as C;
Route::middleware(['web','auth'])->prefix('my-zone-maintenance')->name('zone-maintenance.')->group(function(){
 Route::get('/',[C::class,'index'])->name('index'); Route::post('/tasks',[C::class,'store'])->name('store');
 Route::post('/tasks/{task}/complete',[C::class,'complete'])->name('complete');
 Route::patch('/tasks/{task}/toggle',[C::class,'toggle'])->name('toggle'); Route::delete('/tasks/{task}',[C::class,'destroy'])->name('destroy');
});
