<?php

use App\Http\Controllers\LearnerlearningstrategyeffectivenessassessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-learning-strategy-effectiveness-assessments')
    ->name('sv.p744.')
    ->group(function () {
        Route::get('/', [LearnerlearningstrategyeffectivenessassessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerlearningstrategyeffectivenessassessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearnerlearningstrategyeffectivenessassessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerlearningstrategyeffectivenessassessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerlearningstrategyeffectivenessassessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerlearningstrategyeffectivenessassessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerlearningstrategyeffectivenessassessmentsController::class, 'destroy'])->name('destroy');
    });
