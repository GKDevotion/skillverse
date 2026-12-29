<?php
use App\Http\Controllers\LearningActivityAccessibilityAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-activity-accessibility-assessments')->name('sv.p632.')->group(function () {
    Route::get('/',[LearningActivityAccessibilityAssessmentsController::class,'index'])->name('index');
    Route::get('/create',[LearningActivityAccessibilityAssessmentsController::class,'create'])->name('create');
    Route::post('/',[LearningActivityAccessibilityAssessmentsController::class,'store'])->name('store');
    Route::get('/{record}',[LearningActivityAccessibilityAssessmentsController::class,'show'])->name('show');
    Route::get('/{record}/edit',[LearningActivityAccessibilityAssessmentsController::class,'edit'])->name('edit');
    Route::put('/{record}',[LearningActivityAccessibilityAssessmentsController::class,'update'])->name('update');
    Route::delete('/{record}',[LearningActivityAccessibilityAssessmentsController::class,'destroy'])->name('destroy');
});
