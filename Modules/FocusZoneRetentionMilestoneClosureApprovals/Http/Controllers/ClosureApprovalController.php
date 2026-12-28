<?php

namespace Modules\FocusZoneRetentionMilestoneClosureApprovals\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\FocusZoneRetentionMilestoneClosureApprovals\Models\ClosureApproval;

class ClosureApprovalController extends Controller
{
    public function index()
    {
        $records = ClosureApproval::where('user_id', Auth::id())->latest()->paginate(15);
        return view('focus-zone-retention-milestone-closure-approvals.index', compact('records'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['required', 'integer', 'min:1'],
            'request_title' => ['required', 'string', 'max:180'],
            'closure_summary' => ['nullable', 'string', 'max:5000'],
            'requested_reviewer' => ['nullable', 'string', 'max:180'],
        ]);

        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';
        $data['requested_at'] = now();
        ClosureApproval::create($data);

        return back()->with('success', 'Closure approval request submitted.');
    }

    public function update(Request $request, ClosureApproval $closureApproval)
    {
        abort_unless($closureApproval->user_id === Auth::id(), 403);

        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected,needs_changes'],
            'review_note' => ['nullable', 'string', 'max:5000'],
        ]);

        $data['reviewed_at'] = $data['status'] === 'pending' ? null : now();
        $closureApproval->update($data);

        return back()->with('success', 'Your closure request record was updated.');
    }
}
