<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementReconciliationInsights\Http\Controllers\StatementReconciliationInsightsController;
Route::middleware(['web','auth'])->get('/my-focus-zone-statement-insights',[StatementReconciliationInsightsController::class,'index'])->name('focus-zone-statement-insights.index');
