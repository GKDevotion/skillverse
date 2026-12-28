<?php
use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionMilestoneClosureReadiness\Http\Controllers\ClosureReadinessController;
Route::middleware(['web','auth'])->get('/my-focus-zone-retention-milestone-closure-readiness',[ClosureReadinessController::class,'index'])->name('my-focus-zone-retention-milestone-closure-readiness');
