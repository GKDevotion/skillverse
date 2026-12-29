<?php

use App\Http\Controllers\LearningResourceAccessibilityCheckController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-resource-accessibility-checks')->name('sv.p501.')->group(function () {
    Route::get('/', [LearningResourceAccessibilityCheckController::class, 'index'])->name('index');
    Route::get('/create', [LearningResourceAccessibilityCheckController::class, 'create'])->name('create');
    Route::post('/', [LearningResourceAccessibilityCheckController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearningResourceAccessibilityCheckController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningResourceAccessibilityCheckController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningResourceAccessibilityCheckController::class, 'destroy'])->name('destroy');
});
