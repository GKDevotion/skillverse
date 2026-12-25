<?php
use Illuminate\Support\Facades\Route;
use Modules\DistractionLog\Http\Controllers\DistractionLogController;
Route::middleware(['web','auth'])->group(function () {
    Route::get('/my-distraction-log',[DistractionLogController::class,'index'])->name('distraction-log.index');
    Route::post('/my-distraction-log',[DistractionLogController::class,'store'])->name('distraction-log.store');
    Route::delete('/my-distraction-log/{log}',[DistractionLogController::class,'destroy'])->name('distraction-log.destroy');
});
