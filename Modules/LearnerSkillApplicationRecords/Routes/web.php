<?php

use App\Http\Controllers\LearnerSkillApplicationRecordsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-skill-application-records')
    ->name('sv.p542.')
    ->group(function () {
        Route::get('/', [LearnerSkillApplicationRecordsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerSkillApplicationRecordsController::class, 'create'])->name('create');
        Route::post('/', [LearnerSkillApplicationRecordsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerSkillApplicationRecordsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerSkillApplicationRecordsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerSkillApplicationRecordsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerSkillApplicationRecordsController::class, 'destroy'])->name('destroy');
    });
