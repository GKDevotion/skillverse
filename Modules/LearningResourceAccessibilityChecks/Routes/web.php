<?php

use App\Http\Controllers\LearningResourceAccessibilityChecksController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-accessibility-checks')
    ->name('sv.p538.')
    ->group(function () {
        Route::get('/', [LearningResourceAccessibilityChecksController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceAccessibilityChecksController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceAccessibilityChecksController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningResourceAccessibilityChecksController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningResourceAccessibilityChecksController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningResourceAccessibilityChecksController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningResourceAccessibilityChecksController::class, 'destroy'])->name('destroy');
    });
