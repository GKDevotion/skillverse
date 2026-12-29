<?php
use App\Http\Controllers\LearnerKnowledgeUnderstandingAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-knowledge-understanding-assessments')->name('sv.p621.')->group(function () {
    Route::get('/', [LearnerKnowledgeUnderstandingAssessmentsController::class,'index'])->name('index');
    Route::get('/create', [LearnerKnowledgeUnderstandingAssessmentsController::class,'create'])->name('create');
    Route::post('/', [LearnerKnowledgeUnderstandingAssessmentsController::class,'store'])->name('store');
    Route::get('/{record}', [LearnerKnowledgeUnderstandingAssessmentsController::class,'show'])->name('show');
    Route::get('/{record}/edit', [LearnerKnowledgeUnderstandingAssessmentsController::class,'edit'])->name('edit');
    Route::put('/{record}', [LearnerKnowledgeUnderstandingAssessmentsController::class,'update'])->name('update');
    Route::delete('/{record}', [LearnerKnowledgeUnderstandingAssessmentsController::class,'destroy'])->name('destroy');
});
