<?php

namespace Modules\FocusReflections\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusReflections\Models\FocusSessionReflection;
use Modules\StudyFocus\Models\StudyFocusSession;

class FocusReflectionController extends Controller
{
    public function index(Request $request)
    {
        $reflections = FocusSessionReflection::where('user_id', $request->user()->id)
            ->latest()->paginate(15);
        return view('focusreflections::index', compact('reflections'));
    }

    public function store(Request $request, int $session)
    {
        $data = $request->validate([
            'focus_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'mood' => ['nullable', 'in:energised,calm,neutral,tired,distracted'],
            'reflection' => ['nullable', 'string', 'max:2000'],
        ]);

        $ownedSession = StudyFocusSession::where('id', $session)
            ->where('user_id', $request->user()->id)->firstOrFail();

        FocusSessionReflection::updateOrCreate(
            ['study_focus_session_id' => $ownedSession->id],
            ['user_id' => $request->user()->id] + $data
        );

        return redirect()->route('focus-reflections.index')->with('success', 'Your reflection was saved.');
    }
}
