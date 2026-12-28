<?php

namespace App\Http\Controllers;

use App\Models\GovernanceReviewSchedule;
use Illuminate\Http\Request;

class GovernanceReviewScheduleController extends Controller
{
    public function index(Request $request)
    {
        $items = GovernanceReviewSchedule::where('user_id',$request->user()->id)->latest()->paginate(15);
        return view('focus-zone-retention-governance-review-schedules.index',compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'review_reference'=>['nullable','string','max:40'],
            'review_title'=>['required','string','max:180'],
            'review_scope'=>['required','in:general,risks,controls,process,compliance'],
            'objectives'=>['nullable','string','max:5000'],
            'planned_start'=>['nullable','date'],
            'planned_end'=>['nullable','date','after_or_equal:planned_start'],
            'review_status'=>['required','in:planned,in_progress,completed,cancelled'],
            'review_notes'=>['nullable','string','max:5000'],
        ]);
        GovernanceReviewSchedule::create($data+['user_id'=>$request->user()->id]);
        return back()->with('success','Governance review scheduled.');
    }
}
