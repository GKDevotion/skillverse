<?php

use App\Http\Controllers\CoursemodulepracticalreadinessreviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-module-practical-readiness-reviews')
    ->name('sv.p740.')
    ->group(function () {
        Route::get('/', [CoursemodulepracticalreadinessreviewsController::class, 'index'])->name('index');
        Route::get('/create', [CoursemodulepracticalreadinessreviewsController::class, 'create'])->name('create');
        Route::post('/', [CoursemodulepracticalreadinessreviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [CoursemodulepracticalreadinessreviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CoursemodulepracticalreadinessreviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CoursemodulepracticalreadinessreviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CoursemodulepracticalreadinessreviewsController::class, 'destroy'])->name('destroy');
    });
