<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernancePolicyReviewController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-governance-policy-reviews')->name('focus-zone-retention-governance-policy-reviews.')->group(function () {
 Route::get('/', [GovernancePolicyReviewController::class,'index'])->name('index');
 Route::get('/create', [GovernancePolicyReviewController::class,'create'])->name('create');
 Route::post('/', [GovernancePolicyReviewController::class,'store'])->name('store');
 Route::get('/{record}/edit', [GovernancePolicyReviewController::class,'edit'])->name('edit');
 Route::put('/{record}', [GovernancePolicyReviewController::class,'update'])->name('update');
 Route::delete('/{record}', [GovernancePolicyReviewController::class,'destroy'])->name('destroy');
});
