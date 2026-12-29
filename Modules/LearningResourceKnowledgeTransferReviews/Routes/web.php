<?php
use App\Http\Controllers\LearningResourceKnowledgeTransferReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-resource-knowledge-transfer-reviews')->name('learning-resource-knowledge-transfer-reviews.')->group(function () {
 Route::get('/',[LearningResourceKnowledgeTransferReviewsController::class,'index'])->name('index');
 Route::get('/create',[LearningResourceKnowledgeTransferReviewsController::class,'create'])->name('create');
 Route::post('/',[LearningResourceKnowledgeTransferReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[LearningResourceKnowledgeTransferReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearningResourceKnowledgeTransferReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearningResourceKnowledgeTransferReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearningResourceKnowledgeTransferReviewsController::class,'destroy'])->name('destroy');
});
