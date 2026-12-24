<?php

namespace Modules\StudyFocus\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Modules\StudyFocus\Models\StudyFocusSession;
use Modules\FocusGoals\Models\FocusGoal;

class StudyFocusController extends Controller
{
    public function index(Request $request)
    {
        $sessions = StudyFocusSession::where('user_id', $request->user()->id)
            ->latest('started_at')->paginate(15);

        $todayMinutes = StudyFocusSession::where('user_id', $request->user()->id)
            ->whereDate('started_at', today())->sum('completed_minutes');

        $focusGoals = FocusGoal::where('user_id', $request->user()->id)
            ->where('status', 'active')->orderBy('title')->get(['id', 'title']);

        return view('studyfocus::index', compact('sessions', 'todayMinutes', 'focusGoals'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'label' => ['nullable', 'string', 'max:120'],
            'planned_minutes' => ['required', 'integer', 'min:1', 'max:240'],
            'completed_minutes' => ['required', 'integer', 'min:1', 'max:240'],
            'focus_goal_id' => ['nullable', 'integer', 'exists:focus_goals,id'],
        ]);

        if ($data['completed_minutes'] > $data['planned_minutes']) {
            return back()->withErrors(['completed_minutes' => 'Completed minutes cannot exceed planned minutes.'])->withInput();
        }

        if (!empty($data['focus_goal_id'])) {
            $ownsGoal = FocusGoal::where('id', $data['focus_goal_id'])
                ->where('user_id', $request->user()->id)->exists();
            if (!$ownsGoal) {
                return back()->withErrors(['focus_goal_id' => 'Please select one of your own goals.'])->withInput();
            }
        }

        $ended = Carbon::now();
        StudyFocusSession::create([
            'user_id' => $request->user()->id,
            'focus_goal_id' => $data['focus_goal_id'] ?? null,
            'label' => $data['label'] ?? null,
            'planned_minutes' => $data['planned_minutes'],
            'completed_minutes' => $data['completed_minutes'],
            'status' => 'completed',
            'started_at' => $ended->copy()->subMinutes($data['completed_minutes']),
            'ended_at' => $ended,
        ]);

        return redirect()->route('study-focus.index')->with('success', 'Focus session saved.');
    }
}
