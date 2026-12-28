<?php

use App\Http\Controllers\PrivacyRequestStakeholderReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-stakeholder-reviews')->name('privacy_request_stakeholder_reviews.')->group(function () {
    Route::get('/', [PrivacyRequestStakeholderReviewsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestStakeholderReviewsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestStakeholderReviewsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestStakeholderReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestStakeholderReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestStakeholderReviewsController::class, 'destroy'])->name('destroy');
});
