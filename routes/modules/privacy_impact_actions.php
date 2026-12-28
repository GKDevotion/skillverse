<?php

use App\Http\Controllers\PrivacyImpactActionsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-impact-actions')->name('privacy_impact_actions.')->group(function () {
    Route::get('/', [PrivacyImpactActionsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyImpactActionsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyImpactActionsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyImpactActionsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyImpactActionsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyImpactActionsController::class, 'destroy'])->name('destroy');
});
