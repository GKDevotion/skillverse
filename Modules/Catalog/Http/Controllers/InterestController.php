<?php
namespace Modules\Catalog\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Modules\Catalog\Models\Category;
class InterestController extends Controller {
 public function edit(Request $request): View {
  $categories=Category::where('is_active',true)->orderBy('sort_order')->get();
  $selected=$request->user()->interests()->pluck('categories.id')->all();
  return view('catalog.interests',compact('categories','selected'));
 }
 public function update(Request $request): RedirectResponse {
  $data=$request->validate(['categories'=>['nullable','array','max:12'],'categories.*'=>['integer','distinct','exists:categories,id'],
   'levels'=>['nullable','array'],'levels.*'=>['in:beginner,intermediate,advanced,professional']]);
  $sync=[]; foreach($data['categories']??[] as $id) $sync[$id]=['preferred_level'=>$data['levels'][$id]??'beginner'];
  $request->user()->interests()->sync($sync);
  return back()->with('success','Your interests have been updated.');
 }
}
