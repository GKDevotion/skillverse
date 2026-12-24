<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusInsights\Http\Controllers\FocusInsightsController;

Route::middleware(['web', 'auth'])->prefix('my-focus-insights')->name('focus-insights.')->group(function () {
    Route::get('/', [FocusInsightsController::class, 'index'])->name('index');
});
