<?php

namespace Modules\FocusGoals\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusGoals\Models\FocusGoal;
use Illuminate\Support\Facades\DB;

class FocusGoalController extends Controller
{
    public function index(Request $request)
    {
        $goals = FocusGoal::where('user_id', $request->user()->id)
            ->withSum('focusSessions as completed_minutes', 'completed_minutes')
            ->latest()->paginate(12);
        return view('focusgoals::index', compact('goals'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'target_minutes' => ['required', 'integer', 'min:1', 'max:100000'],
            'target_date' => ['nullable', 'date', 'after_or_equal:today'],
        ]);
        $request->user()->focusGoals()->create($data);
        return redirect()->route('focus-goals.index')->with('success', 'Focus goal created.');
    }

    public function update(Request $request, FocusGoal $goal)
    {
        abort_unless($goal->user_id === $request->user()->id, 404);
        $data = $request->validate(['status' => ['required', 'in:active,completed,paused']]);
        $goal->update($data);
        return back()->with('success', 'Goal updated.');
    }

    public function destroy(Request $request, FocusGoal $goal)
    {
        abort_unless($goal->user_id === $request->user()->id, 404);
        $goal->delete();
        return back()->with('success', 'Goal deleted.');
    }
}
