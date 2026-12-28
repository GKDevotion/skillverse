<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneInsights\Http\Controllers\RetentionMilestoneInsightsController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-insights')->name('focus-zone.retention.milestone-insights.')->group(function () {
    Route::get('/', [RetentionMilestoneInsightsController::class, 'index'])->name('index');
    Route::get('/export', [RetentionMilestoneInsightsController::class, 'export'])->name('export');
});
