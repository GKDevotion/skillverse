<?php

use Illuminate\Support\Facades\Route;
use Modules\InstructorDashboard\Http\Controllers\InstructorDashboardController;

Route::middleware(['web', 'auth'])->get('/instructor/dashboard', [InstructorDashboardController::class, 'index'])
    ->name('instructor.dashboard');
