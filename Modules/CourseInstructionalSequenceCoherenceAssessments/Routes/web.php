<?php

use App\Http\Controllers\CourseInstructionalSequenceCoherenceAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-instructional-sequence-coherence-assessments')->name('course-instructional-sequence-coherence-assessments.')->group(function () {
    Route::get('/', [CourseInstructionalSequenceCoherenceAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [CourseInstructionalSequenceCoherenceAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [CourseInstructionalSequenceCoherenceAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseInstructionalSequenceCoherenceAssessmentsController::class, 'show'])->name('show');
});
