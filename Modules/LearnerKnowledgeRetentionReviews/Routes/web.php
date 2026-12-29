<?php
use App\Http\Controllers\LearnerKnowledgeRetentionReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-knowledge-retention-reviews')->name('sv.p631.')->group(function () {
    Route::get('/',[LearnerKnowledgeRetentionReviewsController::class,'index'])->name('index');
    Route::get('/create',[LearnerKnowledgeRetentionReviewsController::class,'create'])->name('create');
    Route::post('/',[LearnerKnowledgeRetentionReviewsController::class,'store'])->name('store');
    Route::get('/{record}',[LearnerKnowledgeRetentionReviewsController::class,'show'])->name('show');
    Route::get('/{record}/edit',[LearnerKnowledgeRetentionReviewsController::class,'edit'])->name('edit');
    Route::put('/{record}',[LearnerKnowledgeRetentionReviewsController::class,'update'])->name('update');
    Route::delete('/{record}',[LearnerKnowledgeRetentionReviewsController::class,'destroy'])->name('destroy');
});
