<?php

use App\Http\Controllers\LearnerCourseSupportPlanController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-course-support-plans')->name('sv.p505.')->group(function () {
    Route::get('/', [LearnerCourseSupportPlanController::class, 'index'])->name('index');
    Route::get('/create', [LearnerCourseSupportPlanController::class, 'create'])->name('create');
    Route::post('/', [LearnerCourseSupportPlanController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearnerCourseSupportPlanController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerCourseSupportPlanController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerCourseSupportPlanController::class, 'destroy'])->name('destroy');
});
