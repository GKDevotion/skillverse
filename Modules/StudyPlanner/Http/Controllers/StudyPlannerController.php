<?php

namespace Modules\StudyPlanner\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\StudyPlanner\Models\StudyPlanSession;

class StudyPlannerController extends Controller
{
    public function index(Request $request)
    {
        $sessions = StudyPlanSession::where('user_id', $request->user()->id)
            ->orderBy('starts_at')->paginate(20);

        return view('study-planner::index', compact('sessions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'course_id' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:600'],
        ]);

        $request->user()->studyPlanSessions()->create($data + ['status' => 'planned']);

        return back()->with('success', 'Study session scheduled.');
    }

    public function complete(Request $request, StudyPlanSession $session)
    {
        abort_unless((int) $session->user_id === (int) $request->user()->id, 404);
        $session->update(['status' => 'completed', 'completed_at' => now()]);

        return back()->with('success', 'Study session marked complete.');
    }

    public function destroy(Request $request, StudyPlanSession $session)
    {
        abort_unless((int) $session->user_id === (int) $request->user()->id, 404);
        $session->delete();

        return back()->with('success', 'Study session removed.');
    }
}
