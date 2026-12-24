<?php

use Illuminate\Support\Facades\Route;
use Modules\ContentInsights\Http\Controllers\ContentInsightsController;

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/content-insights', [ContentInsightsController::class, 'index'])->name('admin.content-insights.index');
});
