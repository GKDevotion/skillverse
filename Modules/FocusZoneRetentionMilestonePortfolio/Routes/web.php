<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestonePortfolio\Http\Controllers\FocusZoneRetentionMilestonePortfolioController as C;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-milestone-portfolio')->name('focus-zone.retention-milestone-portfolio.')->group(function(){
 Route::get('/',[C::class,'index'])->name('index'); Route::get('/export',[C::class,'export'])->name('export');
});