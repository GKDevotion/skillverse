<?php
use Illuminate\Support\Facades\Route;use Modules\FocusZonePurchaseOrderNotes\Http\Controllers\FocusZonePurchaseOrderNoteController as C;
Route::middleware(['web','auth'])->prefix('my-focus-zone-purchase-orders/{order}/notes')->name('focus-zone-purchase-order-notes.')->group(function(){Route::get('/',[C::class,'index'])->name('index');Route::post('/',[C::class,'store'])->name('store');Route::delete('/{note}',[C::class,'destroy'])->name('destroy');});
