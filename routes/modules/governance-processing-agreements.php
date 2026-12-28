<?php

use App\Http\Controllers\GovernanceProcessingAgreementsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-processing-agreements')
    ->name('governance-processing-agreements.')
    ->group(function () {
        Route::get('/', [GovernanceProcessingAgreementsController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceProcessingAgreementsController::class, 'create'])->name('create');
        Route::post('/', [GovernanceProcessingAgreementsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceProcessingAgreementsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceProcessingAgreementsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceProcessingAgreementsController::class, 'destroy'])->name('destroy');
    });
