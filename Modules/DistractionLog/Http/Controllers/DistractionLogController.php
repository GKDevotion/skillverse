<?php
namespace Modules\DistractionLog\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\DistractionCategories\Models\DistractionCategory;
use Modules\DistractionLog\Models\DistractionLog;
use Modules\StudyFocus\Models\StudyFocusSession;
class DistractionLogController extends Controller {
    public function index(Request $request) {
        $categories=DistractionCategory::where('user_id',$request->user()->id)->orderBy('name')->get();
        $logs=DistractionLog::where('user_id',$request->user()->id)->latest('occurred_at')->paginate(15);
        return view('distractionlog::index',compact('categories','logs'));
    }
    public function store(Request $request) {
        $data=$request->validate([
            'distraction_category_id'=>'nullable|integer',
            'study_focus_session_id'=>'nullable|integer',
            'category_name'=>'nullable|string|max:80',
            'description'=>'nullable|string|max:500',
            'duration_minutes'=>'required|integer|min:0|max:1440',
            'occurred_at'=>'required|date'
        ]);
        $category=null;
        if(!empty($data['distraction_category_id'])) {
            $category=DistractionCategory::where('user_id',$request->user()->id)->findOrFail($data['distraction_category_id']);
        }
        if(!empty($data['study_focus_session_id'])) {
            StudyFocusSession::where('user_id',$request->user()->id)->findOrFail($data['study_focus_session_id']);
        }
        DistractionLog::create([
            'user_id'=>$request->user()->id,
            'study_focus_session_id'=>$data['study_focus_session_id']??null,
            'distraction_category_id'=>$category?->id,
            'category_name'=>$category?->name ?? ($data['category_name']??null),
            'description'=>$data['description']??null,
            'duration_minutes'=>$data['duration_minutes'],
            'occurred_at'=>$data['occurred_at']
        ]);
        return back()->with('success','Distraction recorded.');
    }
    public function destroy(Request $request, DistractionLog $log) {
        abort_unless($log->user_id===$request->user()->id,404);
        $log->delete();
        return back()->with('success','Distraction record deleted.');
    }
}
