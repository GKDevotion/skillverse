<?php

use App\Http\Controllers\LearnerStudyReflectionRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-study-reflection-records')->name('sv.p502.')->group(function () {
    Route::get('/', [LearnerStudyReflectionRecordController::class, 'index'])->name('index');
    Route::get('/create', [LearnerStudyReflectionRecordController::class, 'create'])->name('create');
    Route::post('/', [LearnerStudyReflectionRecordController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearnerStudyReflectionRecordController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerStudyReflectionRecordController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerStudyReflectionRecordController::class, 'destroy'])->name('destroy');
});
