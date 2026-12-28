<?php

use App\Http\Controllers\GovernancePrivacyTrainingRecordsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-privacy-training-records')
    ->name('governance-privacy-training-records.')
    ->group(function () {
        Route::get('/', [GovernancePrivacyTrainingRecordsController::class, 'index'])->name('index');
        Route::get('/create', [GovernancePrivacyTrainingRecordsController::class, 'create'])->name('create');
        Route::post('/', [GovernancePrivacyTrainingRecordsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernancePrivacyTrainingRecordsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernancePrivacyTrainingRecordsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernancePrivacyTrainingRecordsController::class, 'destroy'])->name('destroy');
    });
