<?php

use App\Http\Controllers\GovernanceDataQualityReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-data-quality-reviews')
    ->name('governance-data-quality-reviews.')
    ->group(function () {
        Route::get('/', [GovernanceDataQualityReviewsController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceDataQualityReviewsController::class, 'create'])->name('create');
        Route::post('/', [GovernanceDataQualityReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceDataQualityReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceDataQualityReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceDataQualityReviewsController::class, 'destroy'])->name('destroy');
    });
