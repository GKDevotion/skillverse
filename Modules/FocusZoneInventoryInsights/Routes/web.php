<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneInventoryInsights\Http\Controllers\FocusZoneInventoryInsightsController as C;
Route::middleware(['web','auth'])->get('/my-focus-zone-inventory-insights',[C::class,'index'])->name('focus-zone-inventory-insights.index');
