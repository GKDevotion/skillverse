<?php
use App\Http\Controllers\CourseKnowledgeCheckReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-knowledge-check-reviews')->name('sv.p560.')->group(function() {
 Route::get('/',[CourseKnowledgeCheckReviewsController::class,'index'])->name('index');
 Route::get('/create',[CourseKnowledgeCheckReviewsController::class,'create'])->name('create');
 Route::post('/',[CourseKnowledgeCheckReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[CourseKnowledgeCheckReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[CourseKnowledgeCheckReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[CourseKnowledgeCheckReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[CourseKnowledgeCheckReviewsController::class,'destroy'])->name('destroy');
});
