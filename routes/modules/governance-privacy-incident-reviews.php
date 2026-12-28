<?php

use App\Http\Controllers\GovernancePrivacyIncidentReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-privacy-incident-reviews')
    ->name('governance-privacy-incident-reviews.')
    ->group(function () {
        Route::get('/', [GovernancePrivacyIncidentReviewsController::class, 'index'])->name('index');
        Route::get('/create', [GovernancePrivacyIncidentReviewsController::class, 'create'])->name('create');
        Route::post('/', [GovernancePrivacyIncidentReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernancePrivacyIncidentReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernancePrivacyIncidentReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernancePrivacyIncidentReviewsController::class, 'destroy'])->name('destroy');
    });
