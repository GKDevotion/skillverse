<?php

use App\Http\Controllers\RetentionSustainmentHealthController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->get(
    '/my-focus-zone-retention-sustainment-health',
    [RetentionSustainmentHealthController::class, 'index']
)->name('focus-zone-retention-sustainment-health.index');
