<?php

use App\Http\Controllers\PrivacyProcessorInstructionsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-processor-instructions')->name('privacy_processor_instructions.')->group(function () {
    Route::get('/', [PrivacyProcessorInstructionsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyProcessorInstructionsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyProcessorInstructionsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyProcessorInstructionsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyProcessorInstructionsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyProcessorInstructionsController::class, 'destroy'])->name('destroy');
});
