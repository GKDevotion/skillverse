@extends('layouts.app')
@section('content')
<div class="container py-4">
    <a href="{{ route('learning.courses.show',$course) }}" class="small text-decoration-none">← {{ $course->title }}</a>
    <h1 class="h3 mt-2 mb-4">Course quizzes</h1>
    <div class="list-group">
    @forelse($quizzes as $quiz)
        <div class="list-group-item d-flex justify-content-between align-items-center gap-3">
            <div><div class="fw-semibold">{{ $quiz->title }}</div><small class="text-muted">{{ $quiz->questions_count }} questions · Pass mark {{ $quiz->pass_mark }}%</small></div>
            <a href="{{ route('assessment.take',$quiz) }}" class="btn btn-sm btn-primary">Start quiz</a>
        </div>
    @empty<div class="list-group-item text-muted">No quizzes are available for this course.</div>@endforelse
    </div>
</div>
@endsection
