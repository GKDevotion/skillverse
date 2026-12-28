<?php

use App\Http\Controllers\PrivacyRequestClosureReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-closure-reviews')->name('privacy_request_closure_reviews.')->group(function () {
    Route::get('/', [PrivacyRequestClosureReviewsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestClosureReviewsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestClosureReviewsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestClosureReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestClosureReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestClosureReviewsController::class, 'destroy'])->name('destroy');
});
