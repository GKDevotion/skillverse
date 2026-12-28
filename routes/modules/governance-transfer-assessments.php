<?php

use App\Http\Controllers\GovernanceTransferAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-transfer-assessments')
    ->name('governance-transfer-assessments.')
    ->group(function () {
        Route::get('/', [GovernanceTransferAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceTransferAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [GovernanceTransferAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceTransferAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceTransferAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceTransferAssessmentsController::class, 'destroy'])->name('destroy');
    });
