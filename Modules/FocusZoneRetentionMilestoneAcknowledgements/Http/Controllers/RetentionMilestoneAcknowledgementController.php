<?php

namespace Modules\FocusZoneRetentionMilestoneAcknowledgements\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\FocusZoneRetentionMilestoneAcknowledgements\Models\RetentionMilestoneAcknowledgement;

class RetentionMilestoneAcknowledgementController extends Controller
{
    public function index(Request $request)
    {
        $acknowledgements = RetentionMilestoneAcknowledgement::where('user_id', $request->user()->id)
            ->latest('acknowledged_on')->paginate(20);

        return view('focus-zone-retention-milestone-acknowledgements::index', compact('acknowledgements'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['required', 'integer', 'min:1'],
            'participant_name' => ['required', 'string', 'max:160'],
            'participant_role' => ['nullable', 'string', 'max:100'],
            'acknowledgement_type' => ['required', Rule::in(['reviewed', 'accepted', 'commented', 'declined'])],
            'comment' => ['nullable', 'string', 'max:10000'],
            'acknowledged_on' => ['required', 'date'],
            'reference_code' => ['nullable', 'string', 'max:80'],
        ]);

        $milestone = DB::table('focus_zone_retention_action_milestones')
            ->where('id', $data['milestone_id'])
            ->where('user_id', $request->user()->id)->first();
        abort_unless($milestone, 404);

        $data['user_id'] = $request->user()->id;
        RetentionMilestoneAcknowledgement::create($data);

        return back()->with('success', 'Acknowledgement record saved.');
    }

    public function destroy(Request $request, int $acknowledgement)
    {
        RetentionMilestoneAcknowledgement::where('user_id', $request->user()->id)
            ->findOrFail($acknowledgement)->delete();

        return back()->with('success', 'Acknowledgement record deleted.');
    }
}
