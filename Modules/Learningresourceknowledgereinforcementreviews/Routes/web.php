<?php

use App\Http\Controllers\LearningresourceknowledgereinforcementreviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-knowledge-reinforcement-reviews')
    ->name('sv.p738.')
    ->group(function () {
        Route::get('/', [LearningresourceknowledgereinforcementreviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearningresourceknowledgereinforcementreviewsController::class, 'create'])->name('create');
        Route::post('/', [LearningresourceknowledgereinforcementreviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningresourceknowledgereinforcementreviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningresourceknowledgereinforcementreviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningresourceknowledgereinforcementreviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningresourceknowledgereinforcementreviewsController::class, 'destroy'])->name('destroy');
    });
