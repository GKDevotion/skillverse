<?php
use Illuminate\Support\Facades\Route;
use Modules\ZoneMaintenanceInsights\Http\Controllers\ZoneMaintenanceInsightsController as C;
Route::middleware(['web','auth'])->get('/my-zone-maintenance-insights',[C::class,'index'])->name('zone-maintenance-insights.index');
