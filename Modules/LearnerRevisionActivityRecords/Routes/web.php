<?php
use App\Http\Controllers\LearnerRevisionActivityRecordsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-revision-activity-records')->name('sv.p559.')->group(function() {
 Route::get('/',[LearnerRevisionActivityRecordsController::class,'index'])->name('index');
 Route::get('/create',[LearnerRevisionActivityRecordsController::class,'create'])->name('create');
 Route::post('/',[LearnerRevisionActivityRecordsController::class,'store'])->name('store');
 Route::get('/{record}',[LearnerRevisionActivityRecordsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearnerRevisionActivityRecordsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerRevisionActivityRecordsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerRevisionActivityRecordsController::class,'destroy'])->name('destroy');
});
