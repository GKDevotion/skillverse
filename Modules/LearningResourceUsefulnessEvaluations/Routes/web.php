<?php
use App\Http\Controllers\LearningResourceUsefulnessEvaluationsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-resource-usefulness-evaluations')->name('sv.p551.')->group(function() {
 Route::get('/',[LearningResourceUsefulnessEvaluationsController::class,'index'])->name('index');
 Route::get('/create',[LearningResourceUsefulnessEvaluationsController::class,'create'])->name('create');
 Route::post('/',[LearningResourceUsefulnessEvaluationsController::class,'store'])->name('store');
 Route::get('/{record}',[LearningResourceUsefulnessEvaluationsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearningResourceUsefulnessEvaluationsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearningResourceUsefulnessEvaluationsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearningResourceUsefulnessEvaluationsController::class,'destroy'])->name('destroy');
});
