<?php

use App\Http\Controllers\PrivacyRequestPerformanceMetricsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-performance-metrics')->name('privacy_request_performance_metrics.')->group(function () {
    Route::get('/', [PrivacyRequestPerformanceMetricsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestPerformanceMetricsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestPerformanceMetricsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestPerformanceMetricsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestPerformanceMetricsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestPerformanceMetricsController::class, 'destroy'])->name('destroy');
});
