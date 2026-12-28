<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceRiskAssessmentController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-governance-risk-assessments')->name('focus_zone_retention_governance_risk_assessments.')->group(function () {
    Route::get('/', [GovernanceRiskAssessmentController::class, 'index'])->name('index');
    Route::get('/create', [GovernanceRiskAssessmentController::class, 'create'])->name('create');
    Route::post('/', [GovernanceRiskAssessmentController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [GovernanceRiskAssessmentController::class, 'edit'])->name('edit');
    Route::put('/{record}', [GovernanceRiskAssessmentController::class, 'update'])->name('update');
    Route::delete('/{record}', [GovernanceRiskAssessmentController::class, 'destroy'])->name('destroy');
});
