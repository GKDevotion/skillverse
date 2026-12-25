<?php
namespace Modules\FocusMilestones\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\FocusMilestones\Models\FocusMilestone;
class FocusMilestoneController extends Controller {
    public function index(Request $request) {
        $milestones = FocusMilestone::where('user_id',$request->user()->id)->latest('starts_on')->paginate(12);
        return view('focusmilestones::index', compact('milestones'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'title'=>'required|string|max:120','description'=>'nullable|string|max:2000',
            'target_minutes'=>'required|integer|min:1|max:100000',
            'starts_on'=>'required|date','ends_on'=>'required|date|after_or_equal:starts_on'
        ]);
        $data['user_id']=$request->user()->id;
        FocusMilestone::create($data);
        return back()->with('success','Focus milestone created.');
    }
    public function update(Request $request, FocusMilestone $milestone) {
        abort_unless($milestone->user_id === $request->user()->id, 404);
        $data=$request->validate(['is_completed'=>'required|boolean']);
        $milestone->update($data);
        return back()->with('success','Milestone updated.');
    }
    public function destroy(Request $request, FocusMilestone $milestone) {
        abort_unless($milestone->user_id === $request->user()->id, 404);
        $milestone->delete();
        return back()->with('success','Milestone deleted.');
    }
}
