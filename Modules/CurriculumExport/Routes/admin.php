<?php
use Illuminate\Support\Facades\Route;
use Modules\CurriculumExport\Http\Controllers\ApprovedCurriculumExportController;
Route::middleware(['web','auth'])->prefix('admin/curriculum-export')->name('admin.curriculum-export.')->group(function(){Route::get('/',[ApprovedCurriculumExportController::class,'index'])->name('index');Route::get('/{draftId}/download',[ApprovedCurriculumExportController::class,'download'])->name('download');});
