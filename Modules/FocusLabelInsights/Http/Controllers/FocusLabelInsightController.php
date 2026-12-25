<?php
namespace Modules\FocusLabelInsights\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class FocusLabelInsightController extends Controller {
 public function index(Request $request) {
  $userId=$request->user()->id;
  $labels=DB::table('focus_labels as l')->leftJoin('focus_session_label_links as x','x.focus_label_id','=','l.id')->leftJoin('study_focus_sessions as s',function($join) use($userId){$join->on('s.id','=','x.study_focus_session_id')->where('s.user_id','=',$userId);})
   ->where('l.user_id',$userId)->groupBy('l.id','l.name')->select('l.id','l.name',DB::raw('COUNT(s.id) as session_count'),DB::raw('COALESCE(SUM(s.completed_minutes),0) as total_minutes'))->orderByDesc('total_minutes')->get();
  return view('focuslabelinsights::index',compact('labels'));
 }
}