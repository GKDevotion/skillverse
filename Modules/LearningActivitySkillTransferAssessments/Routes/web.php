<?php
use App\Http\Controllers\LearningActivitySkillTransferAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-activity-skill-transfer-assessments')->name('learning-activity-skill-transfer-assessments.')->group(function(){
 Route::get('/',[LearningActivitySkillTransferAssessmentsController::class,'index'])->name('index');
 Route::get('/create',[LearningActivitySkillTransferAssessmentsController::class,'create'])->name('create');
 Route::post('/',[LearningActivitySkillTransferAssessmentsController::class,'store'])->name('store');
 Route::get('/{record}',[LearningActivitySkillTransferAssessmentsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearningActivitySkillTransferAssessmentsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearningActivitySkillTransferAssessmentsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearningActivitySkillTransferAssessmentsController::class,'destroy'])->name('destroy');
});
