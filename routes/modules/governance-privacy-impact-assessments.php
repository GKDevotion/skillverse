<?php

use App\Http\Controllers\GovernancePrivacyImpactAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-privacy-impact-assessments')
    ->name('governance-privacy-impact-assessments.')
    ->group(function () {
        Route::get('/', [GovernancePrivacyImpactAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [GovernancePrivacyImpactAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [GovernancePrivacyImpactAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernancePrivacyImpactAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernancePrivacyImpactAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernancePrivacyImpactAssessmentsController::class, 'destroy'])->name('destroy');
    });
