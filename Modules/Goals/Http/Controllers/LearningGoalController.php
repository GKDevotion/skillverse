<?php

namespace Modules\Goals\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Goals\Models\LearningGoal;

class LearningGoalController extends Controller
{
    public function index(Request $request)
    {
        $goals = LearningGoal::where('user_id',$request->user()->id)->latest()->get();
        return view('goals::index', compact('goals'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>['required','string','max:191'],
            'goal_type'=>['required',Rule::in(['weekly_minutes','courses','lessons','custom'])],
            'target_value'=>['required','integer','min:1','max:100000'],
            'period_start'=>['required','date'],
            'period_end'=>['required','date','after_or_equal:period_start'],
        ]);
        LearningGoal::create([...$data,'user_id'=>$request->user()->id,'current_value'=>0,'status'=>'active']);
        return back()->with('success','Learning goal created.');
    }

    public function updateProgress(Request $request, LearningGoal $goal)
    {
        abort_unless((int)$goal->user_id === (int)$request->user()->id,403);
        $data=$request->validate(['current_value'=>['required','integer','min:0','max:100000']]);
        $goal->update(['current_value'=>$data['current_value']]);
        return back()->with('success','Goal progress updated.');
    }

    public function destroy(Request $request, LearningGoal $goal)
    {
        abort_unless((int)$goal->user_id === (int)$request->user()->id,403);
        $goal->delete();
        return back()->with('success','Learning goal removed.');
    }
}
