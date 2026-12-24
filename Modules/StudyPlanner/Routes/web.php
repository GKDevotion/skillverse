<?php

use Illuminate\Support\Facades\Route;
use Modules\StudyPlanner\Http\Controllers\StudyPlannerController;

Route::middleware(['web', 'auth'])->prefix('my-study-planner')->name('study-planner.')->group(function () {
    Route::get('/', [StudyPlannerController::class, 'index'])->name('index');
    Route::post('/', [StudyPlannerController::class, 'store'])->name('store');
    Route::patch('/{session}/complete', [StudyPlannerController::class, 'complete'])->name('complete');
    Route::delete('/{session}', [StudyPlannerController::class, 'destroy'])->name('destroy');
});
