<?php

namespace Modules\StudyFocus\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Modules\StudyFocus\Models\StudyFocusSession;

class StudyFocusController extends Controller
{
    public function index(Request $request)
    {
        $sessions = StudyFocusSession::where('user_id', $request->user()->id)
            ->latest('started_at')->paginate(15);

        $todayMinutes = StudyFocusSession::where('user_id', $request->user()->id)
            ->whereDate('started_at', today())->sum('completed_minutes');

        return view('studyfocus::index', compact('sessions', 'todayMinutes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'label' => ['nullable', 'string', 'max:120'],
            'planned_minutes' => ['required', 'integer', 'min:1', 'max:240'],
            'completed_minutes' => ['required', 'integer', 'min:1', 'max:240'],
        ]);

        if ($data['completed_minutes'] > $data['planned_minutes']) {
            return back()->withErrors(['completed_minutes' => 'Completed minutes cannot exceed planned minutes.'])->withInput();
        }

        $ended = Carbon::now();
        StudyFocusSession::create([
            'user_id' => $request->user()->id,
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
