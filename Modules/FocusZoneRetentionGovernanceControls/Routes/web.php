<?php

use App\Http\Controllers\GovernanceControlController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-governance-controls')
    ->name('focus-zone-retention-governance-controls.')
    ->group(function () {
        Route::get('/', [GovernanceControlController::class,'index'])->name('index');
        Route::post('/', [GovernanceControlController::class,'store'])->name('store');
    });
