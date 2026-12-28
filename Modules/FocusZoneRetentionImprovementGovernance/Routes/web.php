<?php

use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionImprovementGovernance\Http\Controllers\FocusZoneRetentionImprovementGovernanceController as Controller;

Route::middleware(['web', 'auth'])->get(
    '/my-focus-zone-retention-improvement-governance',
    [Controller::class, 'index']
)->name('focus-zone.retention.improvement-governance');
