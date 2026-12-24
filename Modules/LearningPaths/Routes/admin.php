<?php

use Illuminate\Support\Facades\Route;
use Modules\LearningPaths\Http\Controllers\AdminLearningPathController;

Route::middleware(['web', 'auth'])->prefix('admin/learning-paths')->name('admin.learning-paths.')->group(function () {
    Route::get('/', [AdminLearningPathController::class, 'index'])->name('index');
    Route::get('/create', [AdminLearningPathController::class, 'create'])->name('create');
    Route::post('/', [AdminLearningPathController::class, 'store'])->name('store');
    Route::get('/{learningPath}/edit', [AdminLearningPathController::class, 'edit'])->name('edit');
    Route::put('/{learningPath}', [AdminLearningPathController::class, 'update'])->name('update');
    Route::delete('/{learningPath}', [AdminLearningPathController::class, 'destroy'])->name('destroy');
    Route::post('/{learningPath}/courses', [AdminLearningPathController::class, 'addCourse'])->name('courses.store');
    Route::delete('/{learningPath}/courses/{item}', [AdminLearningPathController::class, 'removeCourse'])->name('courses.destroy');
});
