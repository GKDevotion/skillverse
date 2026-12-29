<?php
use App\Http\Controllers\LearnerProgressSupportActionController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-progress-support-actions')->name('sv.p512.')->group(function () {
 Route::get('/',[LearnerProgressSupportActionController::class,'index'])->name('index');
 Route::get('/create',[LearnerProgressSupportActionController::class,'create'])->name('create');
 Route::post('/',[LearnerProgressSupportActionController::class,'store'])->name('store');
 Route::get('/{record}/edit',[LearnerProgressSupportActionController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerProgressSupportActionController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerProgressSupportActionController::class,'destroy'])->name('destroy');
});
