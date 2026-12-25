<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZonePurchaseOrderInsights\Http\Controllers\FocusZonePurchaseOrderInsightsController as C;
Route::middleware(['web','auth'])->get('/my-focus-zone-purchase-order-insights',[C::class,'index'])->name('focus-zone-purchase-order-insights.index');
