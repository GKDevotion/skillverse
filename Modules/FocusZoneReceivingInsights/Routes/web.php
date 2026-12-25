<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneReceivingInsights\Http\Controllers\FocusZoneReceivingInsightsController as C;
Route::middleware(['web','auth'])->get('/my-focus-zone-receiving-insights',[C::class,'index'])->name('focus-zone-receiving-insights.index');
