<?php
use Illuminate\Support\Facades\Route;
use Modules\Recommendations\Http\Controllers\RecommendationController;
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-recommendations', [RecommendationController::class, 'index'])->name('recommendations.index');
    Route::post('/my-recommendations/preferences', [RecommendationController::class, 'updatePreference'])->name('recommendations.preferences');
});
