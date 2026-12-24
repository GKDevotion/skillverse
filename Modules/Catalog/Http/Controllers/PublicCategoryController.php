<?php
namespace Modules\Catalog\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\Catalog\Models\Category;
class PublicCategoryController extends Controller {
 public function index(): View {
  $categories=Category::where('is_active',true)->with(['subcategories'=>fn($q)=>$q->where('is_active',true)])->orderBy('sort_order')->orderBy('name')->get();
  return view('catalog.explore',compact('categories'));
 }
 public function show(string $slug): View {
  $category=Category::where('is_active',true)->where('slug',$slug)->with([
   'subcategories'=>fn($q)=>$q->where('is_active',true),'topics'=>fn($q)=>$q->where('is_active',true),
   'modules'=>fn($q)=>$q->where('is_enabled',true)
  ])->firstOrFail();
  return view('catalog.category',compact('category'));
 }
}
