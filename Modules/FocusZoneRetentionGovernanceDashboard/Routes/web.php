<?php

use App\Http\Controllers\GovernanceDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->get('/my-focus-zone-retention-governance-dashboard',
    [GovernanceDashboardController::class,'index'])->name('focus-zone-retention-governance-dashboard.index');
