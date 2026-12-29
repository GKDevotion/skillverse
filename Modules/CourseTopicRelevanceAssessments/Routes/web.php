<?php
use App\Http\Controllers\CourseTopicRelevanceAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-topic-relevance-assessments')->name('sv.p630.')->group(function () {
    Route::get('/',[CourseTopicRelevanceAssessmentsController::class,'index'])->name('index');
    Route::get('/create',[CourseTopicRelevanceAssessmentsController::class,'create'])->name('create');
    Route::post('/',[CourseTopicRelevanceAssessmentsController::class,'store'])->name('store');
    Route::get('/{record}',[CourseTopicRelevanceAssessmentsController::class,'show'])->name('show');
    Route::get('/{record}/edit',[CourseTopicRelevanceAssessmentsController::class,'edit'])->name('edit');
    Route::put('/{record}',[CourseTopicRelevanceAssessmentsController::class,'update'])->name('update');
    Route::delete('/{record}',[CourseTopicRelevanceAssessmentsController::class,'destroy'])->name('destroy');
});
