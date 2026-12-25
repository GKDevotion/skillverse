<?php

use Illuminate\Support\Facades\Route;
use Modules\TriggerStrategyLinks\Http\Controllers\TriggerStrategyLinkController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-trigger-strategy-links', [TriggerStrategyLinkController::class, 'index'])->name('trigger-strategy-links.index');
    Route::post('/my-trigger-strategy-links', [TriggerStrategyLinkController::class, 'store'])->name('trigger-strategy-links.store');
    Route::patch('/my-trigger-strategy-links/{link}/toggle', [TriggerStrategyLinkController::class, 'toggle'])->name('trigger-strategy-links.toggle');
    Route::delete('/my-trigger-strategy-links/{link}', [TriggerStrategyLinkController::class, 'destroy'])->name('trigger-strategy-links.destroy');
});
