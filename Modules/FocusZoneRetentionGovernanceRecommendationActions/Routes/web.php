<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceRecommendationActionController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-governance-recommendation-actions')->name('focus-zone-retention-governance-recommendation-actions.')->group(function () {
 Route::get('/', [GovernanceRecommendationActionController::class,'index'])->name('index');
 Route::get('/create', [GovernanceRecommendationActionController::class,'create'])->name('create');
 Route::post('/', [GovernanceRecommendationActionController::class,'store'])->name('store');
 Route::get('/{record}/edit', [GovernanceRecommendationActionController::class,'edit'])->name('edit');
 Route::put('/{record}', [GovernanceRecommendationActionController::class,'update'])->name('update');
 Route::delete('/{record}', [GovernanceRecommendationActionController::class,'destroy'])->name('destroy');
});
