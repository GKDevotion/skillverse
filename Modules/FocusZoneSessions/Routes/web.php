<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneSessions\Http\Controllers\FocusZoneSessionController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-sessions')->name('focus-zone-sessions.')->group(function () {
 Route::get('/',[FocusZoneSessionController::class,'index'])->name('index');
 Route::post('/',[FocusZoneSessionController::class,'store'])->name('store');
});
