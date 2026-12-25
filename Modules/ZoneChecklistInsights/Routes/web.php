<?php
use Illuminate\Support\Facades\Route;
use Modules\ZoneChecklistInsights\Http\Controllers\ZoneChecklistInsightsController;
Route::middleware(['web', 'auth'])->get('/my-zone-checklist-insights', [ZoneChecklistInsightsController::class, 'index'])->name('zone-checklist-insights.index');
