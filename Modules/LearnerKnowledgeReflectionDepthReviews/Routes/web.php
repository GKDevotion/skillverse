<?php
use App\Http\Controllers\LearnerKnowledgeReflectionDepthReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-knowledge-reflection-depth-reviews')->name('learner-knowledge-reflection-depth-reviews.')->group(function(){
 Route::get('/',[LearnerKnowledgeReflectionDepthReviewsController::class,'index'])->name('index');
 Route::get('/create',[LearnerKnowledgeReflectionDepthReviewsController::class,'create'])->name('create');
 Route::post('/',[LearnerKnowledgeReflectionDepthReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[LearnerKnowledgeReflectionDepthReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearnerKnowledgeReflectionDepthReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerKnowledgeReflectionDepthReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerKnowledgeReflectionDepthReviewsController::class,'destroy'])->name('destroy');
});
