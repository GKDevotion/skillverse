<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneCreditNoteAttachments\Http\Controllers\CreditNoteAttachmentController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-supplier-credit-notes/{creditNote}/attachments')->name('focus-zone-credit-note-attachments.')->group(function(){
 Route::get('/',[CreditNoteAttachmentController::class,'index'])->name('index');
 Route::post('/',[CreditNoteAttachmentController::class,'store'])->name('store');
 Route::get('/{attachment}/download',[CreditNoteAttachmentController::class,'download'])->name('download');
 Route::delete('/{attachment}',[CreditNoteAttachmentController::class,'destroy'])->name('destroy');
});
