<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceEvidenceReviewController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-governance-evidence-reviews')->name('focus-zone-retention-governance-evidence-reviews.')->group(function () {
 Route::get('/', [GovernanceEvidenceReviewController::class,'index'])->name('index');
 Route::get('/create', [GovernanceEvidenceReviewController::class,'create'])->name('create');
 Route::post('/', [GovernanceEvidenceReviewController::class,'store'])->name('store');
 Route::get('/{record}/edit', [GovernanceEvidenceReviewController::class,'edit'])->name('edit');
 Route::put('/{record}', [GovernanceEvidenceReviewController::class,'update'])->name('update');
 Route::delete('/{record}', [GovernanceEvidenceReviewController::class,'destroy'])->name('destroy');
});
