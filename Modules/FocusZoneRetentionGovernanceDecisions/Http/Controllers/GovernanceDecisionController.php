<?php

namespace App\Http\Controllers;

use App\Models\GovernanceDecision;
use Illuminate\Http\Request;

class GovernanceDecisionController extends Controller
{
    public function index(Request $request)
    {
        $items = GovernanceDecision::where('user_id', $request->user()->id)->latest()->paginate(15);
        return view('focus-zone-retention-governance-decisions.index', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'decision_reference'=>['nullable','string','max:40'],
            'subject'=>['required','string','max:180'],
            'context'=>['nullable','string','max:5000'],
            'decision'=>['required','string','max:5000'],
            'rationale'=>['nullable','string','max:5000'],
            'decision_status'=>['required','in:draft,approved,rejected,deferred'],
            'decided_on'=>['nullable','date'],
            'review_on'=>['nullable','date'],
        ]);
        GovernanceDecision::create($data + ['user_id' => $request->user()->id]);
        return back()->with('success','Governance decision recorded.');
    }
}
