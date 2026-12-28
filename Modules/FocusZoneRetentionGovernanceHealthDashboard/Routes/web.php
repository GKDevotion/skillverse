<?php

use App\Http\Controllers\GovernanceHealthDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->get('/my-focus-zone-retention-governance-health',
    [GovernanceHealthDashboardController::class,'index'])
    ->name('focus-zone-retention-governance-health.index');
