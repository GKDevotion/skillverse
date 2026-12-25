<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneQuoteInsights\Http\Controllers\FocusZoneQuoteInsightsController as C;
Route::middleware(['web','auth'])->get('/my-focus-zone-quote-insights',[C::class,'index'])->name('focus-zone-quote-insights.index');
