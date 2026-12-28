<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneEvidence\Http\Controllers\FocusZoneRetentionMilestoneEvidenceController as C;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-milestone-evidence')->name('focus-zone.retention-milestone-evidence.')->group(function(){
 Route::get('/',[C::class,'index'])->name('index'); Route::post('/',[C::class,'store'])->name('store');
 Route::get('/{evidence}/download',[C::class,'download'])->name('download'); Route::delete('/{evidence}',[C::class,'destroy'])->name('destroy');
});