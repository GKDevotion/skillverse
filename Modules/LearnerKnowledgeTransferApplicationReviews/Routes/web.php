<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerKnowledgeTransferApplicationReviewsController;

Route::middleware(['web', 'auth'])->prefix('learner-knowledge-transfer-application-reviews')->name('sv.p721.')->group(function () {
    Route::get('/', [LearnerKnowledgeTransferApplicationReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerKnowledgeTransferApplicationReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerKnowledgeTransferApplicationReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerKnowledgeTransferApplicationReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerKnowledgeTransferApplicationReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerKnowledgeTransferApplicationReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerKnowledgeTransferApplicationReviewsController::class, 'destroy'])->name('destroy');
});
