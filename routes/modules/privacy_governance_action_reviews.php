<?php

use App\Http\Controllers\PrivacyGovernanceActionReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-governance-action-reviews')->name('privacy_governance_action_reviews.')->group(function () {
    Route::get('/', [PrivacyGovernanceActionReviewsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyGovernanceActionReviewsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyGovernanceActionReviewsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyGovernanceActionReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyGovernanceActionReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyGovernanceActionReviewsController::class, 'destroy'])->name('destroy');
});
