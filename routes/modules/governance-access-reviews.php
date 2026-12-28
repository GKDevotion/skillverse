<?php

use App\Http\Controllers\GovernanceAccessReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-access-reviews')->name('governance-access-reviews.')->group(function () {
    Route::get('/', [GovernanceAccessReviewsController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceAccessReviewsController::class, 'create'])->name('create');
    Route::post('/', [GovernanceAccessReviewsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceAccessReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceAccessReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceAccessReviewsController::class, 'destroy'])->name('destroy');
});
