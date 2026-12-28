<?php

use App\Http\Controllers\GovernancePrivacyReviewFindingsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-privacy-review-findings')
    ->name('governance-privacy-review-findings.')
    ->group(function () {
        Route::get('/', [GovernancePrivacyReviewFindingsController::class, 'index'])->name('index');
        Route::get('/create', [GovernancePrivacyReviewFindingsController::class, 'create'])->name('create');
        Route::post('/', [GovernancePrivacyReviewFindingsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernancePrivacyReviewFindingsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernancePrivacyReviewFindingsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernancePrivacyReviewFindingsController::class, 'destroy'])->name('destroy');
    });
