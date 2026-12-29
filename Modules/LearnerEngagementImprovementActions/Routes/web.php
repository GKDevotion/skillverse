<?php

use App\Http\Controllers\LearnerEngagementImprovementActionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-engagement-improvement-actions')
    ->name('sv.p519.')
    ->group(function () {
        Route::get('/', [LearnerEngagementImprovementActionController::class, 'index'])->name('index');
        Route::get('/create', [LearnerEngagementImprovementActionController::class, 'create'])->name('create');
        Route::post('/', [LearnerEngagementImprovementActionController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerEngagementImprovementActionController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerEngagementImprovementActionController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerEngagementImprovementActionController::class, 'destroy'])->name('destroy');
    });
