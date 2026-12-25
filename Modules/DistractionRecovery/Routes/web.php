<?php
use Illuminate\Support\Facades\Route;
use Modules\DistractionRecovery\Http\Controllers\DistractionRecoveryController;
Route::middleware(['web','auth'])->group(function () {
    Route::get('/my-distraction-recovery',[DistractionRecoveryController::class,'index'])->name('distraction-recovery.index');
    Route::post('/my-distraction-recovery',[DistractionRecoveryController::class,'store'])->name('distraction-recovery.store');
    Route::delete('/my-distraction-recovery/{action}',[DistractionRecoveryController::class,'destroy'])->name('distraction-recovery.destroy');
});
