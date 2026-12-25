<?php
namespace Modules\FocusLabels\Http\Controllers;
use App\Http\Controllers\Controller; use Illuminate\Http\Request; use Illuminate\Support\Facades\DB; use Modules\FocusLabels\Models\FocusLabel; use Modules\StudyFocus\Models\StudyFocusSession;
class FocusLabelController extends Controller {
 public function index(Request $r){$labels=FocusLabel::where('user_id',$r->user()->id)->orderBy('name')->get();$sessions=StudyFocusSession::where('user_id',$r->user()->id)->latest()->limit(20)->get();return view('focuslabels::index',compact('labels','sessions'));}
 public function store(Request $r){$d=$r->validate(['name'=>'required|string|max:50']);FocusLabel::firstOrCreate(['user_id'=>$r->user()->id,'name'=>trim($d['name'])]);return back()->with('success','Label saved.');}
 public function attach(Request $r){$d=$r->validate(['label_id'=>'required|integer','session_id'=>'required|integer']);$label=FocusLabel::where('user_id',$r->user()->id)->findOrFail($d['label_id']);$session=StudyFocusSession::where('user_id',$r->user()->id)->findOrFail($d['session_id']);DB::table('focus_session_label_links')->updateOrInsert(['focus_label_id'=>$label->id,'study_focus_session_id'=>$session->id],['created_at'=>now(),'updated_at'=>now()]);return back()->with('success','Label attached.');}
 public function destroy(Request $r,int $id){FocusLabel::where('user_id',$r->user()->id)->findOrFail($id)->delete();return back()->with('success','Label deleted.');}
}