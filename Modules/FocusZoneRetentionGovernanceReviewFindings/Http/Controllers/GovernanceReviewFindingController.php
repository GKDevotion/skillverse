<?php

namespace App\Http\Controllers;

use App\Models\GovernanceReviewFinding;
use Illuminate\Http\Request;

class GovernanceReviewFindingController extends Controller
{
    public function index(Request $request)
    {
        $items = GovernanceReviewFinding::where('user_id',$request->user()->id)->latest()->paginate(15);
        return view('focus-zone-retention-governance-review-findings.index',compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'finding_reference'=>['nullable','string','max:40'],
            'finding_title'=>['required','string','max:180'],
            'observation'=>['nullable','string','max:5000'],
            'expected_condition'=>['nullable','string','max:5000'],
            'finding_severity'=>['required','in:low,medium,high,critical'],
            'finding_status'=>['required','in:open,action_planned,in_progress,closed,accepted'],
            'recommended_action'=>['nullable','string','max:5000'],
            'target_date'=>['nullable','date'],
            'closed_on'=>['nullable','date'],
        ]);
        GovernanceReviewFinding::create($data+['user_id'=>$request->user()->id]);
        return back()->with('success','Review finding recorded.');
    }
}
