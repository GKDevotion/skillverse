<?php

use App\Http\Controllers\PrivacyRequestAppealsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-appeals')->name('privacy_request_appeals.')->group(function () {
    Route::get('/', [PrivacyRequestAppealsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestAppealsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestAppealsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestAppealsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestAppealsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestAppealsController::class, 'destroy'])->name('destroy');
});
