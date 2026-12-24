<?php
use Illuminate\Support\Facades\Route;
use Modules\Search\Http\Controllers\SearchController;
Route::middleware(['web'])->get('/search', [SearchController::class, 'index'])->name('search.index');
