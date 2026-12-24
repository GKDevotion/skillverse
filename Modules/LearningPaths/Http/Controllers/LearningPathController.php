<?php

namespace Modules\LearningPaths\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Modules\LearningPaths\Models\LearningPath;
use Modules\LearningPaths\Models\UserLearningPath;

class LearningPathController extends Controller
{
    public function index()
    {
        $paths = LearningPath::where('is_published', true)
            ->withCount('items')->latest()->paginate(12);

        return view('learning-paths::index', compact('paths'));
    }

    public function show(string $slug)
    {
        $path = LearningPath::where('slug', $slug)->where('is_published', true)
            ->with('items')->firstOrFail();

        $enrolled = auth()->check()
            ? UserLearningPath::where('user_id', auth()->id())->where('learning_path_id', $path->id)->exists()
            : false;

        return view('learning-paths::show', compact('path', 'enrolled'));
    }

    public function start(Request $request, LearningPath $learningPath)
    {
        abort_unless($learningPath->is_published, 404);

        UserLearningPath::firstOrCreate(
            ['user_id' => $request->user()->id, 'learning_path_id' => $learningPath->id],
            ['started_at' => now()]
        );

        return redirect()->route('learning-paths.show', $learningPath->slug)
            ->with('success', 'Learning path added to your plan.');
    }
}
