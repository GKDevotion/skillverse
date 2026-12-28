<?php

use App\Http\Controllers\PrivacyPolicyAcknowledgementsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-policy-acknowledgements')->name('privacy_policy_acknowledgements.')->group(function () {
    Route::get('/', [PrivacyPolicyAcknowledgementsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyPolicyAcknowledgementsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyPolicyAcknowledgementsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyPolicyAcknowledgementsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyPolicyAcknowledgementsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyPolicyAcknowledgementsController::class, 'destroy'])->name('destroy');
});
