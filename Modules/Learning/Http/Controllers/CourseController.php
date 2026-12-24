<?php

namespace Modules\Learning\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Learning\Models\Course;
use Modules\Learning\Models\CourseLesson;
use Modules\Learning\Models\CourseEnrolment;
use Modules\Learning\Models\LessonProgress;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::published()->withCount('lessons')
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . $request->string('q') . '%'))
            ->latest('published_at')->paginate(12)->withQueryString();
        return view('learning.courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        abort_unless($course->status === 'published' && $course->published_at && $course->published_at->lte(now()), 404);
        $course->load('lessons');
        $enrolment = auth()->check()
            ? CourseEnrolment::where('course_id', $course->id)->where('user_id', auth()->id())->first()
            : null;
        return view('learning.courses.show', compact('course', 'enrolment'));
    }

    public function enrol(Course $course)
    {
        abort_unless($course->status === 'published', 404);
        CourseEnrolment::firstOrCreate(
            ['course_id' => $course->id, 'user_id' => auth()->id()],
            ['status' => 'active', 'enrolled_at' => now()]
        );
        return redirect()->route('learning.my')->with('success', 'You are enrolled in this course.');
    }

    public function myLearning()
    {
        $enrolments = CourseEnrolment::with(['course.lessons', 'progress'])
            ->where('user_id', auth()->id())->latest()->paginate(12);
        return view('learning.student.index', compact('enrolments'));
    }

    public function learn(Course $course)
    {
        $enrolment = CourseEnrolment::with(['course.lessons.content', 'progress'])
            ->where('course_id', $course->id)->where('user_id', auth()->id())
            ->where('status', 'active')->firstOrFail();
        return view('learning.student.learn', compact('enrolment'));
    }

    public function completeLesson(Request $request, Course $course, CourseLesson $lesson)
    {
        abort_unless($lesson->course_id === $course->id, 404);
        $enrolment = CourseEnrolment::where('course_id', $course->id)
            ->where('user_id', auth()->id())->where('status', 'active')->firstOrFail();

        DB::transaction(function () use ($enrolment, $lesson, $course) {
            LessonProgress::updateOrCreate(
                ['course_enrolment_id' => $enrolment->id, 'course_lesson_id' => $lesson->id],
                ['completed_at' => now()]
            );
            $total = $course->lessons()->count();
            $done = LessonProgress::where('course_enrolment_id', $enrolment->id)->whereNotNull('completed_at')->count();
            if ($total > 0 && $done >= $total) {
                $enrolment->update(['completed_at' => now(), 'status' => 'completed']);
            }
        });

        return back()->with('success', 'Lesson marked as complete.');
    }
}
