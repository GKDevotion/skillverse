<?php

namespace App\Http\Controllers;

use App\Models\RetentionSustainmentCheckpoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RetentionSustainmentCheckpointController extends Controller
{
    public function index()
    {
        $items = RetentionSustainmentCheckpoint::where('user_id', Auth::id())
            ->orderBy('scheduled_for')->paginate(15);

        return view('focus-zone-retention-sustainment-checkpoints.index', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['nullable', 'integer', 'min:1'],
            'checkpoint_title' => ['required', 'string', 'max:180'],
            'scheduled_for' => ['nullable', 'date'],
            'checkpoint_type' => ['required', Rule::in(['progress', 'quality', 'risk', 'compliance', 'outcome', 'other'])],
            'status' => ['required', Rule::in(['scheduled', 'completed', 'missed', 'rescheduled'])],
            'observation' => ['nullable', 'string', 'max:4000'],
            'next_step' => ['nullable', 'string', 'max:3000'],
        ]);

        $data['user_id'] = Auth::id();
        if ($data['status'] === 'completed') {
            $data['completed_on'] = now()->toDateString();
        }
        RetentionSustainmentCheckpoint::create($data);

        return back()->with('success', 'Sustainment checkpoint added.');
    }

    public function update(Request $request, RetentionSustainmentCheckpoint $checkpoint)
    {
        abort_unless($checkpoint->user_id === Auth::id(), 404);

        $data = $request->validate([
            'checkpoint_title' => ['required', 'string', 'max:180'],
            'scheduled_for' => ['nullable', 'date'],
            'checkpoint_type' => ['required', Rule::in(['progress', 'quality', 'risk', 'compliance', 'outcome', 'other'])],
            'status' => ['required', Rule::in(['scheduled', 'completed', 'missed', 'rescheduled'])],
            'observation' => ['nullable', 'string', 'max:4000'],
            'next_step' => ['nullable', 'string', 'max:3000'],
        ]);

        $data['completed_on'] = $data['status'] === 'completed'
            ? ($checkpoint->completed_on ?: now()->toDateString())
            : null;
        $checkpoint->update($data);

        return back()->with('success', 'Checkpoint updated.');
    }

    public function destroy(RetentionSustainmentCheckpoint $checkpoint)
    {
        abort_unless($checkpoint->user_id === Auth::id(), 404);
        $checkpoint->delete();

        return back()->with('success', 'Checkpoint deleted.');
    }
}
