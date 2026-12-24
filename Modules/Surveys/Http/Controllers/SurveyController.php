<?php

namespace Modules\Surveys\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Surveys\Models\PlatformSurvey;
use Modules\Surveys\Models\PlatformSurveyResponse;

class SurveyController extends Controller
{
    public function show(Request $request, PlatformSurvey $survey)
    {
        abort_unless($survey->is_active && (!$survey->starts_at || $survey->starts_at->isPast()) && (!$survey->ends_at || $survey->ends_at->isFuture()), 404);
        return view('surveys::show', compact('survey'));
    }

    public function submit(Request $request, PlatformSurvey $survey)
    {
        abort_unless($survey->is_active, 404);
        $questions = collect($survey->questions ?? []);
        $rules = [];
        foreach ($questions as $question) {
            $key = 'answers.'.($question['key'] ?? '');
            if (!preg_match('/^[a-zA-Z0-9_]{1,40}$/', (string)($question['key'] ?? ''))) {
                throw ValidationException::withMessages(['answers' => 'Survey configuration contains an invalid question key.']);
            }
            $rules[$key] = ['required', 'string', 'max:2000'];
            if (($question['type'] ?? '') === 'choice') {
                $rules[$key][] = \Illuminate\Validation\Rule::in($question['options'] ?? []);
            }
        }
        $validated = $request->validate($rules);
        $userId = $request->user()?->id;
        if ($userId && PlatformSurveyResponse::where('survey_id', $survey->id)->where('user_id', $userId)->exists()) {
            return back()->withErrors(['survey' => 'You have already submitted this survey.']);
        }

        PlatformSurveyResponse::create([
            'survey_id' => $survey->id,
            'user_id' => $userId,
            'guest_token' => $userId ? null : hash('sha256', $request->session()->getId()),
            'answers' => $validated['answers'] ?? [],
        ]);

        return back()->with('success', 'Thank you for your feedback.');
    }
}
