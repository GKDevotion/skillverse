<?php

use App\Http\Controllers\GovernanceDisposalCertificatesController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-disposal-certificates')
    ->name('governance-disposal-certificates.')
    ->group(function () {
        Route::get('/', [GovernanceDisposalCertificatesController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceDisposalCertificatesController::class, 'create'])->name('create');
        Route::post('/', [GovernanceDisposalCertificatesController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceDisposalCertificatesController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceDisposalCertificatesController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceDisposalCertificatesController::class, 'destroy'])->name('destroy');
    });
