<?php

namespace App\Http\Controllers;

use App\Models\GovernanceControl;
use Illuminate\Http\Request;

class GovernanceControlController extends Controller
{
    public function index(Request $request)
    {
        $items = GovernanceControl::where('user_id', $request->user()->id)->latest()->paginate(15);
        return view('focus-zone-retention-governance-controls.index', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'control_reference'=>['nullable','string','max:40'],
            'control_name'=>['required','string','max:180'],
            'control_description'=>['nullable','string','max:5000'],
            'control_type'=>['required','in:preventive,detective,corrective,directive'],
            'implementation_status'=>['required','in:planned,implemented,under_review,retired'],
            'effectiveness'=>['required','in:not_assessed,effective,partially_effective,ineffective'],
            'last_tested_on'=>['nullable','date'],
            'next_test_due'=>['nullable','date'],
            'evidence_notes'=>['nullable','string','max:5000'],
        ]);
        GovernanceControl::create($data + ['user_id'=>$request->user()->id]);
        return back()->with('success','Governance control recorded.');
    }
}
