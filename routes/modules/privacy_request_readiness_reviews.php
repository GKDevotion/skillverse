<?php

use App\Http\Controllers\PrivacyRequestReadinessReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-readiness-reviews')->name('privacy_request_readiness_reviews.')->group(function () {
    Route::get('/', [PrivacyRequestReadinessReviewsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestReadinessReviewsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestReadinessReviewsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestReadinessReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestReadinessReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestReadinessReviewsController::class, 'destroy'])->name('destroy');
});
