<?php
use App\Http\Controllers\LearningSupportEffectivenessAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-support-effectiveness-assessments')->name('sv.p564.')->group(function() {
 Route::get('/',[LearningSupportEffectivenessAssessmentsController::class,'index'])->name('index');
 Route::get('/create',[LearningSupportEffectivenessAssessmentsController::class,'create'])->name('create');
 Route::post('/',[LearningSupportEffectivenessAssessmentsController::class,'store'])->name('store');
 Route::get('/{record}',[LearningSupportEffectivenessAssessmentsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearningSupportEffectivenessAssessmentsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearningSupportEffectivenessAssessmentsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearningSupportEffectivenessAssessmentsController::class,'destroy'])->name('destroy');
});
