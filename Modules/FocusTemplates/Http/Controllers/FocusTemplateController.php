<?php
namespace Modules\FocusTemplates\Http\Controllers;
use App\Http\Controllers\Controller; use Illuminate\Http\Request; use Modules\FocusTemplates\Models\FocusSessionTemplate;
class FocusTemplateController extends Controller {
 public function index(Request $r){$templates=FocusSessionTemplate::where('user_id',$r->user()->id)->latest()->paginate(12);return view('focustemplates::index',compact('templates'));}
 public function store(Request $r){$d=$r->validate(['name'=>'required|string|max:80','purpose'=>'nullable|string|max:160','duration_minutes'=>'required|integer|min:5|max:180']);$d['user_id']=$r->user()->id;FocusSessionTemplate::create($d);return back()->with('success','Template saved.');}
 public function destroy(Request $r,int $id){FocusSessionTemplate::where('user_id',$r->user()->id)->findOrFail($id)->delete();return back()->with('success','Template deleted.');}
}