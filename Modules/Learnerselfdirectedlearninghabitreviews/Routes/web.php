<?php

use App\Http\Controllers\LearnerselfdirectedlearninghabitreviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-self-directed-learning-habit-reviews')
    ->name('sv.p736.')
    ->group(function () {
        Route::get('/', [LearnerselfdirectedlearninghabitreviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerselfdirectedlearninghabitreviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerselfdirectedlearninghabitreviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerselfdirectedlearninghabitreviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerselfdirectedlearninghabitreviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerselfdirectedlearninghabitreviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerselfdirectedlearninghabitreviewsController::class, 'destroy'])->name('destroy');
    });
