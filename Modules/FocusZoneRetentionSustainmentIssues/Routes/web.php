<?php

use App\Http\Controllers\RetentionSustainmentIssueController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-sustainment-issues')
    ->name('focus-zone-retention-sustainment-issues.')
    ->group(function () {
        Route::get('/', [RetentionSustainmentIssueController::class, 'index'])->name('index');
        Route::post('/', [RetentionSustainmentIssueController::class, 'store'])->name('store');
        Route::put('/{issue}', [RetentionSustainmentIssueController::class, 'update'])->name('update');
        Route::delete('/{issue}', [RetentionSustainmentIssueController::class, 'destroy'])->name('destroy');
    });
