<?php
use Illuminate\Support\Facades\Route;
use Modules\Seo\Http\Controllers\SitemapController;
Route::get('/sitemap.xml',[SitemapController::class,'index'])->name('seo.sitemap');
