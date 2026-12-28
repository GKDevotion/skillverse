<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceReviewCalendarController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-review-calendar')->name('focus_zone_retention_governance_review_calendar.')->group(function () {
    Route::get('/', [GovernanceReviewCalendarController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceReviewCalendarController::class, 'create'])->name('create');
    Route::post('/', [GovernanceReviewCalendarController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceReviewCalendarController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceReviewCalendarController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceReviewCalendarController::class, 'destroy'])->name('destroy');
});
