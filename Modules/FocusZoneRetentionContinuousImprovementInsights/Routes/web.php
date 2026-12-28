<?php

use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionContinuousImprovementInsights\Http\Controllers\FocusZoneRetentionContinuousImprovementInsightsController as Controller;

Route::middleware(['web', 'auth'])->get(
    '/my-focus-zone-retention-continuous-improvement-insights',
    [Controller::class, 'index']
)->name('focus-zone.retention.continuous-improvement-insights');
