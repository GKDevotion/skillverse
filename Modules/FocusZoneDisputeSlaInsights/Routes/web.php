<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneDisputeSlaInsights\Http\Controllers\DisputeSlaInsightsController;
Route::middleware(['web','auth'])->get('/my-focus-zone-dispute-sla-insights',[DisputeSlaInsightsController::class,'index'])->name('focus-zone-dispute-sla-insights.index');
