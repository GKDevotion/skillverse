<?php

namespace Modules\FocusRoutines\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\FocusRoutines\Models\FocusRoutine;

class FocusRoutineController extends Controller
{
    public function index(Request $request)
    {
        $routines = FocusRoutine::where('user_id', $request->user()->id)
            ->latest()->paginate(12);

        return view('focusroutines::index', compact('routines'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'purpose' => ['nullable', 'string', 'max:180'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:240'],
            'steps_text' => ['nullable', 'string', 'max:4000'],
        ]);

        $steps = collect(preg_split('/\\r\\n|\\r|\\n/', $data['steps_text'] ?? ''))
            ->map(fn ($step) => trim($step))
            ->filter()
            ->take(12)
            ->values()
            ->all();

        FocusRoutine::create([
            'user_id' => $request->user()->id,
            'name' => $data['name'],
            'purpose' => $data['purpose'] ?? null,
            'duration_minutes' => $data['duration_minutes'],
            'steps' => $steps,
        ]);

        return back()->with('success', 'Focus routine created.');
    }

    public function complete(Request $request, FocusRoutine $routine)
    {
        abort_unless($routine->user_id === $request->user()->id, 403);

        $routine->increment('times_completed');
        $routine->forceFill(['last_completed_at' => now()])->save();

        return back()->with('success', 'Routine completion recorded.');
    }

    public function toggle(Request $request, FocusRoutine $routine)
    {
        abort_unless($routine->user_id === $request->user()->id, 403);

        $routine->update(['is_active' => ! $routine->is_active]);

        return back()->with('success', 'Routine status updated.');
    }

    public function destroy(Request $request, FocusRoutine $routine)
    {
        abort_unless($routine->user_id === $request->user()->id, 403);
        $routine->delete();

        return back()->with('success', 'Routine deleted.');
    }
}
