<?php
use Illuminate\Support\Facades\Route;
use Modules\CurriculumBuilder\Http\Controllers\CurriculumDraftController;
Route::middleware(['web','auth'])->prefix('instructor/curriculum')->name('curriculum-builder.')->group(function(){
 Route::get('/',[CurriculumDraftController::class,'index'])->name('index'); Route::post('/',[CurriculumDraftController::class,'store'])->name('store');
 Route::get('/{draft}',[CurriculumDraftController::class,'show'])->name('show'); Route::post('/{draft}/sections',[CurriculumDraftController::class,'addSection'])->name('sections.store');
 Route::patch('/{draft}/sections/{section}',[CurriculumDraftController::class,'updateSection'])->name('sections.update'); Route::delete('/{draft}/sections/{section}',[CurriculumDraftController::class,'deleteSection'])->name('sections.destroy'); Route::patch('/{draft}/sections/{section}/move',[CurriculumDraftController::class,'moveSection'])->name('sections.move');
 Route::post('/{draft}/sections/{section}/lessons',[CurriculumDraftController::class,'addLesson'])->name('lessons.store'); Route::patch('/{draft}/sections/{section}/lessons/{lesson}',[CurriculumDraftController::class,'updateLesson'])->name('lessons.update'); Route::delete('/{draft}/sections/{section}/lessons/{lesson}',[CurriculumDraftController::class,'deleteLesson'])->name('lessons.destroy'); Route::patch('/{draft}/sections/{section}/lessons/{lesson}/move',[CurriculumDraftController::class,'moveLesson'])->name('lessons.move');
 Route::post('/{draft}/submit',[CurriculumDraftController::class,'submit'])->name('submit');
});
