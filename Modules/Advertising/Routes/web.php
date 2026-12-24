<?php
use Illuminate\Support\Facades\Route;
use Modules\Advertising\Http\Controllers\AdController;
use Modules\Advertising\Http\Controllers\AdAdminController;
Route::middleware(['web'])->group(function () {
    Route::post('/ads/{creative}/impression', [AdController::class, 'trackImpression'])->middleware('throttle:60,1')->name('ads.impression');
    Route::get('/ads/{creative}/click', [AdController::class, 'click'])->middleware('throttle:30,1')->name('ads.click');
    Route::middleware(['auth'])->prefix('admin/advertising')->name('admin.advertising.')->group(function () {
        Route::get('/', [AdAdminController::class, 'index'])->name('index');
        Route::post('/placements', [AdAdminController::class, 'storePlacement'])->name('placements.store');
        Route::post('/campaigns', [AdAdminController::class, 'storeCampaign'])->name('campaigns.store');
        Route::post('/creatives', [AdAdminController::class, 'storeCreative'])->name('creatives.store');
    });
});
