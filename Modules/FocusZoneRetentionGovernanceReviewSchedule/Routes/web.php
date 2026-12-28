<?php

use App\Http\Controllers\GovernanceReviewScheduleController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-governance-reviews')
    ->name('focus-zone-retention-governance-reviews.')
    ->group(function () {
        Route::get('/',[GovernanceReviewScheduleController::class,'index'])->name('index');
        Route::post('/',[GovernanceReviewScheduleController::class,'store'])->name('store');
    });
