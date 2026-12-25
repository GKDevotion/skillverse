<?php
use Illuminate\Support\Facades\Route;
use Modules\DistractionStrategies\Http\Controllers\DistractionStrategyController;
Route::middleware(['web','auth'])->group(function () {
    Route::get('/my-distraction-strategies',[DistractionStrategyController::class,'index'])->name('distraction-strategies.index');
    Route::post('/my-distraction-strategies',[DistractionStrategyController::class,'store'])->name('distraction-strategies.store');
    Route::patch('/my-distraction-strategies/{strategy}',[DistractionStrategyController::class,'update'])->name('distraction-strategies.update');
    Route::delete('/my-distraction-strategies/{strategy}',[DistractionStrategyController::class,'destroy'])->name('distraction-strategies.destroy');
});
