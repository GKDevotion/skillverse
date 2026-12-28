<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceRecommendationController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-recommendations')->name('focus-zone-retention-governance-recommendations.')->group(function () {
    Route::get('/', [GovernanceRecommendationController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceRecommendationController::class, 'create'])->name('create');
    Route::post('/', [GovernanceRecommendationController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceRecommendationController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceRecommendationController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceRecommendationController::class, 'destroy'])->name('destroy');
});
