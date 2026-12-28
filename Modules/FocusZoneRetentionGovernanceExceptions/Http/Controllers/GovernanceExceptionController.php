<?php

namespace App\Http\Controllers;

use App\Models\GovernanceException;
use Illuminate\Http\Request;

class GovernanceExceptionController extends Controller
{
    public function index(Request $request)
    {
        $items = GovernanceException::where('user_id', $request->user()->id)
            ->latest()->paginate(15);

        return view('focus-zone-retention-governance-exceptions.index', compact('items'));
    }

    public function create()
    {
        return view('focus-zone-retention-governance-exceptions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reference_code' => ['nullable', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:5000'],
            'severity' => ['required', 'in:low,medium,high,critical'],
            'status' => ['required', 'in:open,under_review,mitigated,closed'],
            'identified_on' => ['nullable', 'date'],
            'target_resolution_date' => ['nullable', 'date'],
        ]);
        GovernanceException::create($data + ['user_id' => $request->user()->id]);

        return redirect()->route('focus-zone-retention-governance-exceptions.index')
            ->with('success', 'Governance exception recorded.');
    }

    public function update(Request $request, GovernanceException $exception)
    {
        abort_unless($exception->user_id === $request->user()->id, 403);
        $data = $request->validate([
            'reference_code' => ['nullable', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:5000'],
            'severity' => ['required', 'in:low,medium,high,critical'],
            'status' => ['required', 'in:open,under_review,mitigated,closed'],
            'identified_on' => ['nullable', 'date'],
            'target_resolution_date' => ['nullable', 'date'],
            'resolution_notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $data['resolved_at'] = in_array($data['status'], ['mitigated', 'closed'], true)
            ? ($exception->resolved_at ?? now()) : null;
        $exception->update($data);

        return back()->with('success', 'Governance exception updated.');
    }
}
