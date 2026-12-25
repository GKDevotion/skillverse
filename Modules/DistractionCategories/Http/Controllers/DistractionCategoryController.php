<?php
namespace Modules\DistractionCategories\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\DistractionCategories\Models\DistractionCategory;
class DistractionCategoryController extends Controller {
    public function index(Request $request) {
        $categories=DistractionCategory::where('user_id',$request->user()->id)->orderBy('name')->get();
        return view('distractioncategories::index',compact('categories'));
    }
    public function store(Request $request) {
        $data=$request->validate(['name'=>'required|string|max:80','color'=>'nullable|regex:/^#[0-9A-Fa-f]{6}$/']);
        $data['user_id']=$request->user()->id; $data['color']=$data['color']??'#6c757d';
        DistractionCategory::create($data);
        return back()->with('success','Distraction category added.');
    }
    public function destroy(Request $request, DistractionCategory $category) {
        abort_unless($category->user_id===$request->user()->id,404);
        $category->delete();
        return back()->with('success','Category deleted. Existing distraction records keep their saved category label.');
    }
}
