<?php

use Illuminate\Support\Facades\Route;
use Modules\Goals\Http\Controllers\LearningGoalController;

Route::middleware(['web','auth'])->group(function () {
    Route::get('/my-learning-goals',[LearningGoalController::class,'index'])->name('goals.index');
    Route::post('/my-learning-goals',[LearningGoalController::class,'store'])->name('goals.store');
    Route::patch('/my-learning-goals/{goal}/progress',[LearningGoalController::class,'updateProgress'])->name('goals.progress');
    Route::delete('/my-learning-goals/{goal}',[LearningGoalController::class,'destroy'])->name('goals.destroy');
});
