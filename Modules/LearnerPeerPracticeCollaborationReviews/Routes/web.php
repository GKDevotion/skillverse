<?php
use App\Http\Controllers\LearnerPeerPracticeCollaborationReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-peer-practice-collaboration-reviews')->name('learner-peer-practice-collaboration-reviews.')->group(function(){
 Route::get('/',[LearnerPeerPracticeCollaborationReviewsController::class,'index'])->name('index');
 Route::get('/create',[LearnerPeerPracticeCollaborationReviewsController::class,'create'])->name('create');
 Route::post('/',[LearnerPeerPracticeCollaborationReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[LearnerPeerPracticeCollaborationReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearnerPeerPracticeCollaborationReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerPeerPracticeCollaborationReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerPeerPracticeCollaborationReviewsController::class,'destroy'])->name('destroy');
});
