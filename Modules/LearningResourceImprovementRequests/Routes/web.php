<?php
use App\Http\Controllers\LearningResourceImprovementRequestController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-resource-improvement-requests')->name('sv.p508.')->group(function () {
 Route::get('/',[LearningResourceImprovementRequestController::class,'index'])->name('index');
 Route::get('/create',[LearningResourceImprovementRequestController::class,'create'])->name('create');
 Route::post('/',[LearningResourceImprovementRequestController::class,'store'])->name('store');
 Route::get('/{record}/edit',[LearningResourceImprovementRequestController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearningResourceImprovementRequestController::class,'update'])->name('update');
 Route::delete('/{record}',[LearningResourceImprovementRequestController::class,'destroy'])->name('destroy');
});
