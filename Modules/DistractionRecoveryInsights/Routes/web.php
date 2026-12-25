<?php
use Illuminate\Support\Facades\Route;
use Modules\DistractionRecoveryInsights\Http\Controllers\DistractionRecoveryInsightsController;
Route::middleware(['web','auth'])->group(function () {
    Route::get('/my-distraction-recovery-insights',[DistractionRecoveryInsightsController::class,'index'])->name('distraction-recovery-insights.index');
});
