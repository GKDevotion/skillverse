<?php
use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionMilestoneClosureDashboard\Http\Controllers\ClosureDashboardController;
Route::middleware(['web','auth'])->get('/my-focus-zone-retention-milestone-closure-dashboard',[ClosureDashboardController::class,'index'])->name('my-focus-zone-retention-milestone-closure-dashboard');
