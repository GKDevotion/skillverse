<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZones\Http\Controllers\FocusZoneController;
Route::middleware(['web','auth'])->prefix('my-focus-zones')->name('focus-zones.')->group(function () {
    Route::get('/', [FocusZoneController::class,'index'])->name('index');
    Route::post('/', [FocusZoneController::class,'store'])->name('store');
    Route::patch('/{zone}/toggle', [FocusZoneController::class,'toggle'])->name('toggle');
    Route::delete('/{zone}', [FocusZoneController::class,'destroy'])->name('destroy');
});
