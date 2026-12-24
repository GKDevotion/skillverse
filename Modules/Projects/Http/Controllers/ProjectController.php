<?php

namespace Modules\Projects\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Modules\Projects\Models\LearningProject;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = LearningProject::where('status', 'approved')->where('is_public', true)
            ->with('user:id,name')->latest()->paginate(12);

        return view('projects::index', compact('projects'));
    }

    public function create()
    {
        return view('projects::create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'summary' => ['required', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:20000'],
            'project_url' => ['nullable', 'url', 'max:2048'],
            'repository_url' => ['nullable', 'url', 'max:2048'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $base = Str::slug($data['title']) ?: 'project';
        $slug = $base.'-'.Str::lower(Str::random(6));

        $project = LearningProject::create([
            ...$data,
            'user_id' => $request->user()->id,
            'slug' => $slug,
            'status' => 'pending',
            'is_public' => (bool) ($data['is_public'] ?? false),
        ]);

        return redirect()->route('projects.mine')->with('success', 'Project submitted for review.');
    }

    public function mine(Request $request)
    {
        $projects = LearningProject::where('user_id', $request->user()->id)->latest()->paginate(15);

        return view('projects::mine', compact('projects'));
    }

    public function show(string $slug)
    {
        $project = LearningProject::where('slug', $slug)
            ->where('status', 'approved')->where('is_public', true)
            ->with('user:id,name')->firstOrFail();

        return view('projects::show', compact('project'));
    }
}
