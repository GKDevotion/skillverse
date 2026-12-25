<?php
namespace Modules\DistractionRecovery\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\DistractionLog\Models\DistractionLog;
use Modules\DistractionRecovery\Models\DistractionRecoveryAction;
class DistractionRecoveryController extends Controller {
    public function index(Request $request) {
        $logs=DistractionLog::where('user_id',$request->user()->id)->latest('occurred_at')->limit(50)->get();
        $actions=DistractionRecoveryAction::where('user_id',$request->user()->id)->latest('recorded_at')->paginate(15);
        return view('distractionrecovery::index',compact('logs','actions'));
    }
    public function store(Request $request) {
        $data=$request->validate([
            'distraction_log_id'=>'nullable|integer',
            'action_taken'=>'required|string|max:160',
            'return_to_focus_minutes'=>'nullable|integer|min:0|max:1440',
            'reflection'=>'nullable|string|max:2000',
            'recorded_at'=>'required|date'
        ]);
        if(!empty($data['distraction_log_id'])) {
            DistractionLog::where('user_id',$request->user()->id)->findOrFail($data['distraction_log_id']);
        }
        $data['user_id']=$request->user()->id;
        DistractionRecoveryAction::create($data);
        return back()->with('success','Recovery action recorded.');
    }
    public function destroy(Request $request, DistractionRecoveryAction $action) {
        abort_unless($action->user_id===$request->user()->id,404);
        $action->delete();
        return back()->with('success','Recovery action deleted.');
    }
}
