<?php
use App\Http\Controllers\LearningResourceUsageAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-resource-usage-assessments')->name('sv.p628.')->group(function () {
    Route::get('/',[LearningResourceUsageAssessmentsController::class,'index'])->name('index');
    Route::get('/create',[LearningResourceUsageAssessmentsController::class,'create'])->name('create');
    Route::post('/',[LearningResourceUsageAssessmentsController::class,'store'])->name('store');
    Route::get('/{record}',[LearningResourceUsageAssessmentsController::class,'show'])->name('show');
    Route::get('/{record}/edit',[LearningResourceUsageAssessmentsController::class,'edit'])->name('edit');
    Route::put('/{record}',[LearningResourceUsageAssessmentsController::class,'update'])->name('update');
    Route::delete('/{record}',[LearningResourceUsageAssessmentsController::class,'destroy'])->name('destroy');
});
