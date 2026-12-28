<?php

namespace Modules\FocusZoneRetentionMilestoneClosureHandoffs\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\FocusZoneRetentionMilestoneClosureHandoffs\Models\ClosureHandoff;

class ClosureHandoffController extends Controller
{
    public function index()
    {
        $records = ClosureHandoff::where('user_id', Auth::id())->latest()->paginate(15);
        return view('focus-zone-retention-milestone-closure-handoffs.index', compact('records'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['required', 'integer', 'min:1'],
            'handover_title' => ['required', 'string', 'max:180'],
            'recipient_name' => ['required', 'string', 'max:180'],
            'recipient_role' => ['nullable', 'string', 'max:120'],
            'handover_scope' => ['required', 'string', 'max:5000'],
            'outstanding_items' => ['nullable', 'string', 'max:5000'],
            'handover_date' => ['nullable', 'date'],
        ]);
        $data['user_id'] = Auth::id();
        ClosureHandoff::create($data);
        return back()->with('success', 'Closure handover record created.');
    }

    public function update(Request $request, ClosureHandoff $closureHandoff)
    {
        abort_unless($closureHandoff->user_id === Auth::id(), 403);
        $data = $request->validate([
            'status' => ['required', 'in:draft,sent,acknowledged,completed'],
            'acknowledgement_note' => ['nullable', 'string', 'max:5000'],
        ]);
        $closureHandoff->update($data);
        return back()->with('success', 'Closure handover updated.');
    }
}
