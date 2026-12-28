<?php

use App\Http\Controllers\GovernanceDecisionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-governance-decisions')
    ->name('focus-zone-retention-governance-decisions.')
    ->group(function () {
        Route::get('/', [GovernanceDecisionController::class,'index'])->name('index');
        Route::post('/', [GovernanceDecisionController::class,'store'])->name('store');
    });
