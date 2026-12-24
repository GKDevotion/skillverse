<?php
namespace Modules\InstructorTimeOff\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\InstructorTimeOff\Models\InstructorUnavailabilityPeriod;
class InstructorTimeOffController extends Controller
{
    public function index(Request $request)
    {
        $periods = InstructorUnavailabilityPeriod::where('instructor_id',$request->user()->id)
            ->orderBy('starts_at')->paginate(15);
        return view('instructor-time-off::index', compact('periods'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'starts_at'=>['required','date','after:now'],
            'ends_at'=>['required','date','after:starts_at'],
            'reason'=>['nullable','string','max:160'],
        ]);
        InstructorUnavailabilityPeriod::create($data + ['instructor_id'=>$request->user()->id]);
        return back()->with('success','Unavailable period saved.');
    }
    public function destroy(Request $request, int $period)
    {
        $item = InstructorUnavailabilityPeriod::where('id',$period)
            ->where('instructor_id',$request->user()->id)->firstOrFail();
        $item->delete();
        return back()->with('success','Unavailable period removed.');
    }
}
