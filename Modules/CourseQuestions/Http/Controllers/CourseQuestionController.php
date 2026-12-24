<?php

namespace Modules\CourseQuestions\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\CourseQuestions\Models\CourseQuestion;
use Modules\CourseQuestions\Models\CourseQuestionAnswer;

class CourseQuestionController extends Controller
{
    public function index(int $courseId)
    {
        $questions = CourseQuestion::with('answers')
            ->where('course_id', $courseId)->where('status', 'open')
            ->latest()->paginate(15);

        return view('course-questions::index', compact('courseId', 'questions'));
    }

    public function store(Request $request, int $courseId)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        CourseQuestion::create($data + [
            'course_id' => $courseId,
            'user_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Your question has been posted.');
    }

    public function answer(Request $request, CourseQuestion $question)
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:5000']]);

        CourseQuestionAnswer::create($data + [
            'question_id' => $question->id,
            'user_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Your answer has been posted.');
    }
}
