<?php

use App\Http\Controllers\PrivacyRequestEscalationsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-escalations')->name('privacy_request_escalations.')->group(function () {
    Route::get('/', [PrivacyRequestEscalationsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestEscalationsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestEscalationsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestEscalationsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestEscalationsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestEscalationsController::class, 'destroy'])->name('destroy');
});
