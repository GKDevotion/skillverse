<?php
use App\Http\Controllers\LearnerLearningBarrierRecordController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-learning-barrier-records')->name('sv.p506.')->group(function () {
 Route::get('/',[LearnerLearningBarrierRecordController::class,'index'])->name('index');
 Route::get('/create',[LearnerLearningBarrierRecordController::class,'create'])->name('create');
 Route::post('/',[LearnerLearningBarrierRecordController::class,'store'])->name('store');
 Route::get('/{record}/edit',[LearnerLearningBarrierRecordController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerLearningBarrierRecordController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerLearningBarrierRecordController::class,'destroy'])->name('destroy');
});
