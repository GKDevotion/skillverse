<?php

namespace Modules\FocusZoneRetentionMilestoneClosureLessons\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\FocusZoneRetentionMilestoneClosureLessons\Models\ClosureLesson;

class ClosureLessonController extends Controller
{
    public function index()
    {
        $records = ClosureLesson::where('user_id', Auth::id())->latest()->paginate(15);
        return view('focus-zone-retention-milestone-closure-lessons.index', compact('records'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['required', 'integer', 'min:1'],
            'lesson_type' => ['required', 'in:success,challenge,improvement,process'],
            'title' => ['required', 'string', 'max:180'],
            'lesson_detail' => ['required', 'string', 'max:5000'],
            'recommended_action' => ['nullable', 'string', 'max:5000'],
            'impact_level' => ['required', 'in:low,medium,high'],
            'share_with_team' => ['nullable', 'boolean'],
        ]);
        $data['user_id'] = Auth::id();
        $data['share_with_team'] = $request->boolean('share_with_team');
        ClosureLesson::create($data);
        return back()->with('success', 'Closure lesson saved.');
    }

    public function destroy(ClosureLesson $closureLesson)
    {
        abort_unless($closureLesson->user_id === Auth::id(), 403);
        $closureLesson->delete();
        return back()->with('success', 'Closure lesson deleted.');
    }
}
