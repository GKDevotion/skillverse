<?php
use App\Http\Controllers\CourseLessonStructureReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-lesson-structure-reviews')->name('sv.p633.')->group(function () {
    Route::get('/',[CourseLessonStructureReviewsController::class,'index'])->name('index');
    Route::get('/create',[CourseLessonStructureReviewsController::class,'create'])->name('create');
    Route::post('/',[CourseLessonStructureReviewsController::class,'store'])->name('store');
    Route::get('/{record}',[CourseLessonStructureReviewsController::class,'show'])->name('show');
    Route::get('/{record}/edit',[CourseLessonStructureReviewsController::class,'edit'])->name('edit');
    Route::put('/{record}',[CourseLessonStructureReviewsController::class,'update'])->name('update');
    Route::delete('/{record}',[CourseLessonStructureReviewsController::class,'destroy'])->name('destroy');
});
