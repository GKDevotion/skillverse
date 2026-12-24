<?php

use Illuminate\Support\Facades\Route;
use Modules\CurriculumBuilder\Http\Controllers\CurriculumDraftController;

Route::middleware(['web','auth'])->prefix('instructor/curriculum')->name('curriculum-builder.')->group(function () {
    Route::get('/',[CurriculumDraftController::class,'index'])->name('index');
    Route::post('/',[CurriculumDraftController::class,'store'])->name('store');
    Route::get('/{draft}',[CurriculumDraftController::class,'show'])->name('show');
    Route::post('/{draft}/sections',[CurriculumDraftController::class,'addSection'])->name('sections.store');
    Route::post('/{draft}/sections/{section}/lessons',[CurriculumDraftController::class,'addLesson'])->name('lessons.store');
    Route::post('/{draft}/submit',[CurriculumDraftController::class,'submit'])->name('submit');
});
