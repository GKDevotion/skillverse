<?php

use App\Http\Controllers\LearningResourceQualityCheckController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-quality-checks')
    ->name('sv.p528.')
    ->group(function () {
        Route::get('/', [LearningResourceQualityCheckController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceQualityCheckController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceQualityCheckController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningResourceQualityCheckController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningResourceQualityCheckController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningResourceQualityCheckController::class, 'destroy'])->name('destroy');
    });
