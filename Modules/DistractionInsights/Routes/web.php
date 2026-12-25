<?php
use Illuminate\Support\Facades\Route;
use Modules\DistractionInsights\Http\Controllers\DistractionInsightsController;
Route::middleware(['web','auth'])->group(function () {
    Route::get('/my-distraction-insights',[DistractionInsightsController::class,'index'])->name('distraction-insights.index');
});
