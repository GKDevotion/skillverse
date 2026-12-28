<?php

use App\Http\Controllers\PrivacyRequestSlaBreachesController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-sla-breaches')->name('privacy_request_sla_breaches.')->group(function () {
    Route::get('/', [PrivacyRequestSlaBreachesController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestSlaBreachesController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestSlaBreachesController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestSlaBreachesController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestSlaBreachesController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestSlaBreachesController::class, 'destroy'])->name('destroy');
});
