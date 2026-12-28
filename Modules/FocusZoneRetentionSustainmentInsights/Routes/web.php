<?php

use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionSustainmentInsights\Http\Controllers\FocusZoneRetentionSustainmentInsightsController as Controller;

Route::middleware(['web', 'auth'])->get(
    '/my-focus-zone-retention-sustainment-insights',
    [Controller::class, 'index']
)->name('focus-zone.retention.sustainment.insights');
