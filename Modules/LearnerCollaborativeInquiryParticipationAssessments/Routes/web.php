<?php

use App\Http\Controllers\LearnerCollaborativeInquiryParticipationAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->prefix('learner-collaborative-inquiry-participation-assessments')->name('learner-collaborative-inquiry-participation-assessments.')->group(function () {
    Route::get('/', [LearnerCollaborativeInquiryParticipationAssessmentsController::class,'index'])->name('index');
    Route::get('/create', [LearnerCollaborativeInquiryParticipationAssessmentsController::class,'create'])->name('create');
    Route::post('/', [LearnerCollaborativeInquiryParticipationAssessmentsController::class,'store'])->name('store');
    Route::get('/{record}', [LearnerCollaborativeInquiryParticipationAssessmentsController::class,'show'])->name('show');
});
