<?php

use App\Http\Controllers\PrivacyRequestQualityReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-quality-reviews')->name('privacy_request_quality_reviews.')->group(function () {
    Route::get('/', [PrivacyRequestQualityReviewsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestQualityReviewsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestQualityReviewsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestQualityReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestQualityReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestQualityReviewsController::class, 'destroy'])->name('destroy');
});
