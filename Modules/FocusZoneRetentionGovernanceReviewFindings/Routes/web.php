<?php

use App\Http\Controllers\GovernanceReviewFindingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-governance-findings')
    ->name('focus-zone-retention-governance-findings.')
    ->group(function () {
        Route::get('/',[GovernanceReviewFindingController::class,'index'])->name('index');
        Route::post('/',[GovernanceReviewFindingController::class,'store'])->name('store');
    });
