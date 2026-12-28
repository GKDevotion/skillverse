<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneDisputeRetentionPolicies\Http\Controllers\RetentionPolicyController;
Route::middleware(['auth'])->prefix('my-focus-zone-dispute-retention-policies')->name('focus-zone.dispute-retention-policies.')->group(function(){
 Route::get('/',[RetentionPolicyController::class,'index'])->name('index');
 Route::get('/create',[RetentionPolicyController::class,'create'])->name('create');
 Route::post('/',[RetentionPolicyController::class,'store'])->name('store');
 Route::get('/{policy}/edit',[RetentionPolicyController::class,'edit'])->name('edit');
 Route::put('/{policy}',[RetentionPolicyController::class,'update'])->name('update');
 Route::patch('/{policy}/status',[RetentionPolicyController::class,'toggleStatus'])->name('status');
});
