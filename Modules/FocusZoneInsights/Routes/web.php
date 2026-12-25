<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneInsights\Http\Controllers\FocusZoneInsightsController;
Route::middleware(['web','auth'])->get('/my-focus-zone-insights',[FocusZoneInsightsController::class,'index'])->name('focus-zone-insights.index');
