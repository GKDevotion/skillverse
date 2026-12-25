<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZonePurchasingInsights\Http\Controllers\FocusZonePurchasingInsightsController as C;
Route::middleware(['web','auth'])->get('/my-focus-zone-purchase-insights',[C::class,'index'])->name('focus-zone-purchase-insights.index');
