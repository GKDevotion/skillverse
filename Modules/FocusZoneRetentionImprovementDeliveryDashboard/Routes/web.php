<?php

use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionImprovementDeliveryDashboard\Http\Controllers\FocusZoneRetentionImprovementDeliveryDashboardController as Controller;

Route::middleware(['web', 'auth'])->get(
    '/my-focus-zone-retention-improvement-delivery',
    [Controller::class, 'index']
)->name('focus-zone.retention.improvement-delivery');
