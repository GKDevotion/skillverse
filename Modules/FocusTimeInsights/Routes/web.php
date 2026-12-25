<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusTimeInsights\Http\Controllers\FocusTimeInsightsController;
Route::middleware(['web','auth'])->group(function () {
    Route::get('/my-focus-time-insights',[FocusTimeInsightsController::class,'index'])->name('focus-time-insights.index');
});
