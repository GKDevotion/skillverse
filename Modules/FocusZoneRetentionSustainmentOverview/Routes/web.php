<?php

use App\Http\Controllers\RetentionSustainmentOverviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->get(
    '/my-focus-zone-retention-sustainment-overview',
    [RetentionSustainmentOverviewController::class, 'index']
)->name('focus-zone-retention-sustainment-overview.index');
