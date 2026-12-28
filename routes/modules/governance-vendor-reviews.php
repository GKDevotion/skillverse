<?php

use App\Http\Controllers\GovernanceVendorReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-vendor-reviews')->name('governance-vendor-reviews.')->group(function () {
    Route::get('/', [GovernanceVendorReviewsController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceVendorReviewsController::class, 'create'])->name('create');
    Route::post('/', [GovernanceVendorReviewsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceVendorReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceVendorReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceVendorReviewsController::class, 'destroy'])->name('destroy');
});
