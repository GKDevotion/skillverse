<?php

use App\Http\Controllers\GovernancePrivacyReviewSchedulesController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-privacy-review-schedules')
    ->name('governance-privacy-review-schedules.')
    ->group(function () {
        Route::get('/', [GovernancePrivacyReviewSchedulesController::class, 'index'])->name('index');
        Route::get('/create', [GovernancePrivacyReviewSchedulesController::class, 'create'])->name('create');
        Route::post('/', [GovernancePrivacyReviewSchedulesController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernancePrivacyReviewSchedulesController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernancePrivacyReviewSchedulesController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernancePrivacyReviewSchedulesController::class, 'destroy'])->name('destroy');
    });
