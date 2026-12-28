<?php

use App\Http\Controllers\PrivacyRequestRiskAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-risk-assessments')->name('privacy_request_risk_assessments.')->group(function () {
    Route::get('/', [PrivacyRequestRiskAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestRiskAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestRiskAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestRiskAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestRiskAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestRiskAssessmentsController::class, 'destroy'])->name('destroy');
});
