<?php

namespace App\Http\Controllers;

use App\Models\RetentionSustainmentAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RetentionSustainmentActionController extends Controller
{
    public function index()
    {
        $items = RetentionSustainmentAction::where('user_id', Auth::id())
            ->orderBy('target_date')->paginate(15);

        return view('focus-zone-retention-sustainment-actions.index', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['nullable', 'integer', 'min:1'],
            'action_title' => ['required', 'string', 'max:180'],
            'owner_label' => ['nullable', 'string', 'max:120'],
            'target_date' => ['nullable', 'date'],
            'frequency' => ['required', Rule::in(['one_time', 'weekly', 'monthly', 'quarterly', 'annual'])],
            'status' => ['required', Rule::in(['planned', 'active', 'paused', 'completed'])],
            'success_measure' => ['nullable', 'string', 'max:3000'],
            'notes' => ['nullable', 'string', 'max:4000'],
        ]);

        $data['user_id'] = Auth::id();
        RetentionSustainmentAction::create($data);

        return back()->with('success', 'Sustainment action added.');
    }

    public function update(Request $request, RetentionSustainmentAction $action)
    {
        abort_unless($action->user_id === Auth::id(), 404);

        $data = $request->validate([
            'action_title' => ['required', 'string', 'max:180'],
            'owner_label' => ['nullable', 'string', 'max:120'],
            'target_date' => ['nullable', 'date'],
            'frequency' => ['required', Rule::in(['one_time', 'weekly', 'monthly', 'quarterly', 'annual'])],
            'status' => ['required', Rule::in(['planned', 'active', 'paused', 'completed'])],
            'success_measure' => ['nullable', 'string', 'max:3000'],
            'notes' => ['nullable', 'string', 'max:4000'],
        ]);

        $action->update($data);

        return back()->with('success', 'Sustainment action updated.');
    }

    public function destroy(RetentionSustainmentAction $action)
    {
        abort_unless($action->user_id === Auth::id(), 404);
        $action->delete();

        return back()->with('success', 'Sustainment action deleted.');
    }
}
