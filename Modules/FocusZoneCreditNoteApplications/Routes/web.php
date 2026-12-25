<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneCreditNoteApplications\Http\Controllers\CreditNoteApplicationController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-supplier-credit-notes/{creditNote}/applications')->name('focus-zone-credit-note-applications.')->group(function () {
    Route::get('/',[CreditNoteApplicationController::class,'index'])->name('index');
    Route::post('/',[CreditNoteApplicationController::class,'store'])->name('store');
    Route::delete('/{application}',[CreditNoteApplicationController::class,'destroy'])->name('destroy');
});
