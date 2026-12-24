<?php
use Illuminate\Support\Facades\Route;
use Modules\Analytics\Http\Controllers\AnalyticsController;
Route::middleware(['web'])->group(function () {
    Route::post('/analytics/track', [AnalyticsController::class, 'track'])->middleware('throttle:120,1')->name('analytics.track');
    Route::middleware(['auth'])->prefix('admin/analytics')->name('admin.analytics.')->group(function () {
        Route::get('/', [AnalyticsController::class, 'index'])->name('index');
    });
});
