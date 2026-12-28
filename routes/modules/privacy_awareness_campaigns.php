<?php

use App\Http\Controllers\PrivacyAwarenessCampaignsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-awareness-campaigns')->name('privacy_awareness_campaigns.')->group(function () {
    Route::get('/', [PrivacyAwarenessCampaignsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyAwarenessCampaignsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyAwarenessCampaignsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyAwarenessCampaignsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyAwarenessCampaignsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyAwarenessCampaignsController::class, 'destroy'])->name('destroy');
});
