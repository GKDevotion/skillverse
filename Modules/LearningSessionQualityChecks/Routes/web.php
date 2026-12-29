<?php
use App\Http\Controllers\LearningSessionQualityCheckController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-session-quality-checks')->name('sv.p511.')->group(function () {
 Route::get('/',[LearningSessionQualityCheckController::class,'index'])->name('index');
 Route::get('/create',[LearningSessionQualityCheckController::class,'create'])->name('create');
 Route::post('/',[LearningSessionQualityCheckController::class,'store'])->name('store');
 Route::get('/{record}/edit',[LearningSessionQualityCheckController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearningSessionQualityCheckController::class,'update'])->name('update');
 Route::delete('/{record}',[LearningSessionQualityCheckController::class,'destroy'])->name('destroy');
});
