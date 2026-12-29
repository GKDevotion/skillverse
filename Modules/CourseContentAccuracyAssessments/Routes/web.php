<?php
use App\Http\Controllers\CourseContentAccuracyAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-content-accuracy-assessments')->name('sv.p617.')->group(function () {
    Route::get('/', [CourseContentAccuracyAssessmentsController::class,'index'])->name('index');
    Route::get('/create', [CourseContentAccuracyAssessmentsController::class,'create'])->name('create');
    Route::post('/', [CourseContentAccuracyAssessmentsController::class,'store'])->name('store');
    Route::get('/{record}', [CourseContentAccuracyAssessmentsController::class,'show'])->name('show');
    Route::get('/{record}/edit', [CourseContentAccuracyAssessmentsController::class,'edit'])->name('edit');
    Route::put('/{record}', [CourseContentAccuracyAssessmentsController::class,'update'])->name('update');
    Route::delete('/{record}', [CourseContentAccuracyAssessmentsController::class,'destroy'])->name('destroy');
});
