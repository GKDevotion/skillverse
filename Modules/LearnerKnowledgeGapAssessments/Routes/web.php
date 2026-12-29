<?php
use App\Http\Controllers\LearnerKnowledgeGapAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-knowledge-gap-assessments')->name('sv.p549.')->group(function() {
 Route::get('/',[LearnerKnowledgeGapAssessmentsController::class,'index'])->name('index');
 Route::get('/create',[LearnerKnowledgeGapAssessmentsController::class,'create'])->name('create');
 Route::post('/',[LearnerKnowledgeGapAssessmentsController::class,'store'])->name('store');
 Route::get('/{record}',[LearnerKnowledgeGapAssessmentsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearnerKnowledgeGapAssessmentsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerKnowledgeGapAssessmentsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerKnowledgeGapAssessmentsController::class,'destroy'])->name('destroy');
});
