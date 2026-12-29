<?php

use App\Http\Controllers\LearningsessionknowledgeapplicationreviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-knowledge-application-reviews')
    ->name('sv.p745.')
    ->group(function () {
        Route::get('/', [LearningsessionknowledgeapplicationreviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearningsessionknowledgeapplicationreviewsController::class, 'create'])->name('create');
        Route::post('/', [LearningsessionknowledgeapplicationreviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningsessionknowledgeapplicationreviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningsessionknowledgeapplicationreviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningsessionknowledgeapplicationreviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningsessionknowledgeapplicationreviewsController::class, 'destroy'])->name('destroy');
    });
