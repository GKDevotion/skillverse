<?php

use App\Http\Controllers\GovernanceReviewDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->get('/my-focus-zone-retention-governance-review-dashboard',
    [GovernanceReviewDashboardController::class,'index'])
    ->name('focus-zone-retention-governance-review-dashboard.index');
