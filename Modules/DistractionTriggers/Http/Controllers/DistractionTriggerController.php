<?php

namespace Modules\DistractionTriggers\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\DistractionTriggers\Models\DistractionTrigger;

class DistractionTriggerController extends Controller
{
    public function index(Request $request)
    {
        $triggers = DistractionTrigger::where('user_id', $request->user()->id)
            ->latest('noticed_on')->paginate(15);

        return view('distractiontriggers::index', compact('triggers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'trigger_name' => ['required', 'string', 'max:120'],
            'trigger_type' => ['required', 'in:environment,device,people,task,energy,time,other'],
            'details' => ['nullable', 'string', 'max:2000'],
            'occurrences' => ['required', 'integer', 'min:1', 'max:1000'],
            'noticed_on' => ['required', 'date', 'before_or_equal:today'],
        ]);

        DistractionTrigger::create($data + [
            'user_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Trigger recorded.');
    }

    public function toggle(Request $request, DistractionTrigger $trigger)
    {
        abort_unless($trigger->user_id === $request->user()->id, 403);
        $trigger->update(['is_active' => ! $trigger->is_active]);

        return back()->with('success', 'Trigger status updated.');
    }

    public function destroy(Request $request, DistractionTrigger $trigger)
    {
        abort_unless($trigger->user_id === $request->user()->id, 403);
        $trigger->delete();

        return back()->with('success', 'Trigger deleted.');
    }
}
