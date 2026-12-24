<?php

namespace Modules\Assessment\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Learning\Models\Course;
use Modules\Assessment\Models\Quiz;
use Modules\Assessment\Models\QuizAttempt;
use Modules\Assessment\Models\QuizAttemptAnswer;

class QuizController extends Controller
{
    public function index(Course $course)
    {
        $this->ensureEnrolled($course);
        $quizzes = Quiz::where('course_id', $course->id)->where('is_published', true)
            ->withCount('questions')->with(['attempts' => fn ($q) => $q->where('user_id', auth()->id())->whereNotNull('submitted_at')])
            ->get();
        return view('assessment.index', compact('course', 'quizzes'));
    }

    public function take(Quiz $quiz)
    {
        $this->ensureEnrolled($quiz->course);
        abort_unless($quiz->is_published, 404);
        $completedAttempts = $quiz->attempts()->where('user_id', auth()->id())->whereNotNull('submitted_at')->count();
        abort_if($completedAttempts >= $quiz->max_attempts, 403, 'Maximum attempts reached.');

        // Deliberately select only learner-safe columns; never serialize is_correct.
        $questions = $quiz->questions()->with(['options' => fn ($q) => $q->select(['id','question_id','option_text','sort_order'])])->get();
        $attempt = QuizAttempt::firstOrCreate(
            ['quiz_id' => $quiz->id, 'user_id' => auth()->id(), 'attempt_number' => $completedAttempts + 1],
            ['started_at' => now()]
        );
        abort_if($attempt->submitted_at, 403, 'This attempt has already been submitted.');

        return view('assessment.take', compact('quiz', 'questions', 'attempt'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $this->ensureEnrolled($quiz->course);
        $attempt = QuizAttempt::where('quiz_id', $quiz->id)->where('user_id', auth()->id())
            ->whereNull('submitted_at')->latest('id')->firstOrFail();

        $validated = $request->validate([
            'answers' => ['nullable','array'],
            'answers.*' => ['nullable','integer'],
        ]);

        $questions = $quiz->questions()->with('options')->get();
        $answers = $validated['answers'] ?? [];
        $score = 0;
        $total = (int) $questions->sum('points');

        DB::transaction(function () use ($questions, $answers, $attempt, &$score) {
            foreach ($questions as $question) {
                $selectedId = isset($answers[$question->id]) ? (int) $answers[$question->id] : null;
                $option = $selectedId ? $question->options->firstWhere('id', $selectedId) : null;
                abort_if($selectedId && !$option, 422, 'Invalid answer option.');
                $correct = (bool) ($option?->is_correct ?? false);
                $awarded = $correct ? (int) $question->points : 0;
                $score += $awarded;
                QuizAttemptAnswer::create([
                    'quiz_attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'selected_option_id' => $option?->id,
                    'is_correct' => $correct,
                    'awarded_points' => $awarded,
                ]);
            }
            $totalPoints = (int) $questions->sum('points');
            $percentage = $totalPoints > 0 ? (int) floor(($score / $totalPoints) * 100) : 0;
            $attempt->update([
                'score_points' => $score,
                'total_points' => $totalPoints,
                'percentage' => $percentage,
                'passed' => $percentage >= $attempt->quiz->pass_mark,
                'submitted_at' => now(),
            ]);
        });

        return redirect()->route('assessment.result', $attempt)->with('success', 'Quiz submitted.');
    }

    public function result(QuizAttempt $attempt)
    {
        abort_unless($attempt->user_id === auth()->id() && $attempt->submitted_at, 404);
        $attempt->load('quiz');
        return view('assessment.result', compact('attempt'));
    }

    private function ensureEnrolled(Course $course): void
    {
        abort_unless(
            \Modules\Learning\Models\CourseEnrolment::where('course_id', $course->id)
                ->where('user_id', auth()->id())->whereIn('status', ['active','completed'])->exists(),
            403
        );
    }
}
