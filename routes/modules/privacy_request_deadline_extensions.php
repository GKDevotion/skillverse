<?php

use App\Http\Controllers\PrivacyRequestDeadlineExtensionsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-deadline-extensions')->name('privacy_request_deadline_extensions.')->group(function () {
    Route::get('/', [PrivacyRequestDeadlineExtensionsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestDeadlineExtensionsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestDeadlineExtensionsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestDeadlineExtensionsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestDeadlineExtensionsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestDeadlineExtensionsController::class, 'destroy'])->name('destroy');
});
