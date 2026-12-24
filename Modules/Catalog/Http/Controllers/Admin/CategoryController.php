<?php
namespace Modules\Catalog\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Modules\Catalog\Models\Category;
use Modules\Catalog\Services\CategoryService;
use Modules\Catalog\Http\Requests\StoreCategoryRequest;
use Modules\Catalog\Http\Requests\UpdateCategoryRequest;
class CategoryController extends Controller {
 public function index(): View { $categories=Category::withCount(['subcategories','topics'])->orderBy('sort_order')->orderBy('name')->paginate(15); return view('catalog.admin.categories.index',compact('categories')); }
 public function create(): View { return view('catalog.admin.categories.create'); }
 public function store(StoreCategoryRequest $request,CategoryService $service): RedirectResponse { $data=$request->validated(); $data['is_active']=$request->boolean('is_active'); $service->create($data); return redirect()->route('admin.categories.index')->with('success','Category created.'); }
 public function edit(Category $category): View { return view('catalog.admin.categories.edit',compact('category')); }
 public function update(UpdateCategoryRequest $request,Category $category,CategoryService $service): RedirectResponse { $data=$request->validated(); $data['is_active']=$request->boolean('is_active'); $service->update($category,$data); return redirect()->route('admin.categories.index')->with('success','Category updated.'); }
 public function destroy(Category $category): RedirectResponse { $category->delete(); return back()->with('success','Category archived.'); }
}
