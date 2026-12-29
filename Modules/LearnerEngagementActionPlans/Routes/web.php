<?php

use App\Http\Controllers\LearnerEngagementActionPlanController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-engagement-action-plans')
    ->name('sv.p486.')
    ->group(function () {
        Route::get('/', [LearnerEngagementActionPlanController::class, 'index'])->name('index');
        Route::get('/create', [LearnerEngagementActionPlanController::class, 'create'])->name('create');
        Route::post('/', [LearnerEngagementActionPlanController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerEngagementActionPlanController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerEngagementActionPlanController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerEngagementActionPlanController::class, 'destroy'])->name('destroy');
    });
