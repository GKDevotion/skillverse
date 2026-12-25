<?php

namespace Modules\DistractionActionPlans\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\DistractionActionPlans\Models\DistractionActionPlan;

class DistractionActionPlanController extends Controller
{
    public function index(Request $request)
    {
        $plans = DistractionActionPlan::where('user_id', $request->user()->id)
            ->latest()->paginate(12);

        return view('distractionactionplans::index', compact('plans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'action_description' => ['nullable', 'string', 'max:3000'],
            'when_to_use' => ['nullable', 'string', 'max:180'],
            'start_date' => ['required', 'date'],
            'review_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        DistractionActionPlan::create($data + [
            'user_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Prevention action plan created.');
    }

    public function complete(Request $request, DistractionActionPlan $plan)
    {
        abort_unless($plan->user_id === $request->user()->id, 403);
        $plan->increment('completion_count');
        $plan->forceFill(['last_completed_at' => now()])->save();

        return back()->with('success', 'Action completion recorded.');
    }

    public function status(Request $request, DistractionActionPlan $plan)
    {
        abort_unless($plan->user_id === $request->user()->id, 403);
        $data = $request->validate(['status' => ['required', 'in:active,paused,completed']]);
        $plan->update(['status' => $data['status']]);

        return back()->with('success', 'Action plan status updated.');
    }

    public function destroy(Request $request, DistractionActionPlan $plan)
    {
        abort_unless($plan->user_id === $request->user()->id, 403);
        $plan->delete();

        return back()->with('success', 'Action plan deleted.');
    }
}
