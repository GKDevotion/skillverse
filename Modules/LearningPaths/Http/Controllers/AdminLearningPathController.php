<?php

namespace Modules\LearningPaths\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Modules\LearningPaths\Models\LearningPath;
use Modules\LearningPaths\Models\LearningPathItem;

class AdminLearningPathController extends Controller
{
    public function index()
    {
        $paths = LearningPath::withCount('items')->latest()->paginate(20);
        return view('learning-paths::admin.index', compact('paths'));
    }

    public function create()
    {
        return view('learning-paths::admin.form', ['path' => new LearningPath()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['created_by'] = $request->user()->id;
        $path = LearningPath::create($data);

        return redirect()->route('admin.learning-paths.edit', $path)->with('success', 'Learning path created.');
    }

    public function edit(LearningPath $learningPath)
    {
        $learningPath->load('items');
        return view('learning-paths::admin.form', ['path' => $learningPath]);
    }

    public function update(Request $request, LearningPath $learningPath)
    {
        $data = $this->validated($request);
        $learningPath->update($data);
        return back()->with('success', 'Learning path updated.');
    }

    public function destroy(LearningPath $learningPath)
    {
        $learningPath->delete();
        return redirect()->route('admin.learning-paths.index')->with('success', 'Learning path deleted.');
    }

    public function addCourse(Request $request, LearningPath $learningPath)
    {
        $data = $request->validate([
            'course_id' => ['required', 'integer', 'min:1'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ]);

        LearningPathItem::firstOrCreate(
            ['learning_path_id' => $learningPath->id, 'course_id' => $data['course_id']],
            ['sort_order' => $data['sort_order'] ?? 0]
        );

        return back()->with('success', 'Course reference added to the path.');
    }

    public function removeCourse(LearningPath $learningPath, LearningPathItem $item)
    {
        abort_unless((int) $item->learning_path_id === (int) $learningPath->id, 404);
        $item->delete();
        return back()->with('success', 'Course reference removed.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'description' => ['nullable', 'string', 'max:10000'],
            'level' => ['required', Rule::in(['all', 'beginner', 'intermediate', 'advanced'])],
            'is_published' => ['nullable', 'boolean'],
        ]) + ['is_published' => $request->boolean('is_published')];
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'learning-path';
        $slug = $base;
        $suffix = 2;
        while (LearningPath::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }
        return $slug;
    }
}
