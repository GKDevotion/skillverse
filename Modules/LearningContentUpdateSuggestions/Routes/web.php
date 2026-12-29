<?php

use App\Http\Controllers\LearningContentUpdateSuggestionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-content-update-suggestions')->name('sv.p498.')->group(function () {
    Route::get('/', [LearningContentUpdateSuggestionController::class, 'index'])->name('index');
    Route::get('/create', [LearningContentUpdateSuggestionController::class, 'create'])->name('create');
    Route::post('/', [LearningContentUpdateSuggestionController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearningContentUpdateSuggestionController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningContentUpdateSuggestionController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningContentUpdateSuggestionController::class, 'destroy'])->name('destroy');
});
