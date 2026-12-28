<?php

namespace Modules\FocusZoneRetentionMilestoneClosureExceptions\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\FocusZoneRetentionMilestoneClosureExceptions\Models\ClosureException;

class ClosureExceptionController extends Controller
{
    public function index()
    {
        $records = ClosureException::where('user_id', Auth::id())->latest()->paginate(15);
        return view('focus-zone-retention-milestone-closure-exceptions.index', compact('records'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['required', 'integer', 'min:1'],
            'exception_type' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:180'],
            'reason' => ['required', 'string', 'max:5000'],
            'mitigation_plan' => ['nullable', 'string', 'max:5000'],
            'review_due_date' => ['nullable', 'date'],
        ]);
        $data['user_id'] = Auth::id();
        ClosureException::create($data);
        return back()->with('success', 'Closure exception recorded.');
    }

    public function update(Request $request, ClosureException $closureException)
    {
        abort_unless($closureException->user_id === Auth::id(), 403);
        $data = $request->validate([
            'status' => ['required', 'in:open,under_review,resolved,accepted'],
            'mitigation_plan' => ['nullable', 'string', 'max:5000'],
            'review_due_date' => ['nullable', 'date'],
        ]);
        $closureException->update($data);
        return back()->with('success', 'Closure exception updated.');
    }
}
