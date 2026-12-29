<?php
use App\Http\Controllers\CourseLearningOutcomeEvidenceAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-learning-outcome-evidence-assessments')
    ->name('course-learning-outcome-evidence-assessments.')
    ->group(function () {
        Route::get('/', [CourseLearningOutcomeEvidenceAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [CourseLearningOutcomeEvidenceAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [CourseLearningOutcomeEvidenceAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseLearningOutcomeEvidenceAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseLearningOutcomeEvidenceAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLearningOutcomeEvidenceAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLearningOutcomeEvidenceAssessmentsController::class, 'destroy'])->name('destroy');
    });
