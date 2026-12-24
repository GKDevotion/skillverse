<?php

namespace Modules\Surveys\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Surveys\Models\PlatformSurvey;

class SurveyAdminController extends Controller
{
    public function index()
    {
        $surveys = PlatformSurvey::withCount('responses')->latest()->paginate(20);
        return view('surveys::admin.index', compact('surveys'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'questions_json' => ['required', 'json', 'max:20000'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $questions = json_decode($data['questions_json'], true);
        if (!is_array($questions) || count($questions) > 20) {
            return back()->withErrors(['questions_json' => 'Provide a JSON array with up to 20 questions.'])->withInput();
        }
        foreach ($questions as $question) {
            if (!is_array($question) || empty($question['key']) || empty($question['label'])) {
                return back()->withErrors(['questions_json' => 'Each question needs key and label.'])->withInput();
            }
            if (!in_array($question['type'] ?? 'text', ['text', 'choice'], true)) {
                return back()->withErrors(['questions_json' => 'Question type must be text or choice.'])->withInput();
            }
            if (($question['type'] ?? '') === 'choice' && empty($question['options'])) {
                return back()->withErrors(['questions_json' => 'Choice questions need options.'])->withInput();
            }
        }
        PlatformSurvey::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'questions' => $questions,
            'is_active' => (bool)($data['is_active'] ?? false),
        ]);
        return back()->with('success', 'Survey created.');
    }

    public function toggle(PlatformSurvey $survey)
    {
        $survey->update(['is_active' => !$survey->is_active]);
        return back()->with('success', 'Survey status updated.');
    }
}
