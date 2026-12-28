<?php

use App\Http\Controllers\GovernancePrivacyApprovalsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-privacy-approvals')
    ->name('governance-privacy-approvals.')
    ->group(function () {
        Route::get('/', [GovernancePrivacyApprovalsController::class, 'index'])->name('index');
        Route::get('/create', [GovernancePrivacyApprovalsController::class, 'create'])->name('create');
        Route::post('/', [GovernancePrivacyApprovalsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernancePrivacyApprovalsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernancePrivacyApprovalsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernancePrivacyApprovalsController::class, 'destroy'])->name('destroy');
    });
