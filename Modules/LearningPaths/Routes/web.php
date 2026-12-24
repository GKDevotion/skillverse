<?php

use Illuminate\Support\Facades\Route;
use Modules\LearningPaths\Http\Controllers\LearningPathController;

Route::middleware('web')->group(function () {
    Route::get('/learning-paths', [LearningPathController::class, 'index'])->name('learning-paths.index');
    Route::get('/learning-paths/{slug}', [LearningPathController::class, 'show'])->name('learning-paths.show');
    Route::post('/learning-paths/{learningPath}/start', [LearningPathController::class, 'start'])
        ->middleware('auth')->name('learning-paths.start');
});
