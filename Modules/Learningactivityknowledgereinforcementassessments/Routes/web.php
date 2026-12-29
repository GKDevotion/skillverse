<?php

use App\Http\Controllers\LearningactivityknowledgereinforcementassessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-knowledge-reinforcement-assessments')
    ->name('sv.p742.')
    ->group(function () {
        Route::get('/', [LearningactivityknowledgereinforcementassessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearningactivityknowledgereinforcementassessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearningactivityknowledgereinforcementassessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningactivityknowledgereinforcementassessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningactivityknowledgereinforcementassessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningactivityknowledgereinforcementassessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningactivityknowledgereinforcementassessmentsController::class, 'destroy'])->name('destroy');
    });
