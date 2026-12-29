<?php
use App\Http\Controllers\LearnerParticipationFollowUpRecordController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-participation-follow-up-records')->name('sv.p509.')->group(function () {
 Route::get('/',[LearnerParticipationFollowUpRecordController::class,'index'])->name('index');
 Route::get('/create',[LearnerParticipationFollowUpRecordController::class,'create'])->name('create');
 Route::post('/',[LearnerParticipationFollowUpRecordController::class,'store'])->name('store');
 Route::get('/{record}/edit',[LearnerParticipationFollowUpRecordController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerParticipationFollowUpRecordController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerParticipationFollowUpRecordController::class,'destroy'])->name('destroy');
});
