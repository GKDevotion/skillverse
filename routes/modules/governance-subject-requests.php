<?php

use App\Http\Controllers\GovernanceSubjectRequestsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('my-focus-zone-retention-governance-subject-requests')
    ->name('governance-subject-requests.')
    ->group(function () {
        Route::get('/', [GovernanceSubjectRequestsController::class, 'index'])->name('index');
        Route::get('/create', [GovernanceSubjectRequestsController::class, 'create'])->name('create');
        Route::post('/', [GovernanceSubjectRequestsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [GovernanceSubjectRequestsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [GovernanceSubjectRequestsController::class, 'update'])->name('update');
        Route::delete('/{record}', [GovernanceSubjectRequestsController::class, 'destroy'])->name('destroy');
    });
