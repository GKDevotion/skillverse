<?php

namespace Modules\Projects\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Projects\Models\LearningProject;

class AdminProjectReviewController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        abort_unless(in_array($status, ['pending', 'approved', 'rejected', 'all'], true), 422);
        $query = LearningProject::with('user:id,name')->latest();
        if ($status !== 'all') $query->where('status', $status);
        $projects = $query->paginate(20)->withQueryString();

        return view('projects::admin.index', compact('projects', 'status'));
    }

    public function update(Request $request, LearningProject $project)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected', 'pending'])],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $project->update([
            'status' => $data['status'],
            'is_public' => $data['status'] === 'approved' && $request->boolean('is_public'),
            'reviewed_at' => now(),
            'reviewed_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Project review saved.');
    }
}
