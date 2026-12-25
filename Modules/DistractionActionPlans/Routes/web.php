<?php

use Illuminate\Support\Facades\Route;
use Modules\DistractionActionPlans\Http\Controllers\DistractionActionPlanController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-distraction-action-plans', [DistractionActionPlanController::class, 'index'])->name('distraction-action-plans.index');
    Route::post('/my-distraction-action-plans', [DistractionActionPlanController::class, 'store'])->name('distraction-action-plans.store');
    Route::post('/my-distraction-action-plans/{plan}/complete', [DistractionActionPlanController::class, 'complete'])->name('distraction-action-plans.complete');
    Route::patch('/my-distraction-action-plans/{plan}/status', [DistractionActionPlanController::class, 'status'])->name('distraction-action-plans.status');
    Route::delete('/my-distraction-action-plans/{plan}', [DistractionActionPlanController::class, 'destroy'])->name('distraction-action-plans.destroy');
});
