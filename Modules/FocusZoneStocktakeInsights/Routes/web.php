<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStocktakeInsights\Http\Controllers\FocusZoneStocktakeInsightsController as C;
Route::middleware(['web','auth'])->get('/my-focus-zone-stocktake-insights',[C::class,'index'])->name('focus-zone-stocktake-insights.index');
