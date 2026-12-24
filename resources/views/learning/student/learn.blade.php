@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:1000px">
    <a href="{{ route('learning.my') }}" class="small text-decoration-none">← My learning</a>
    <h1 class="h3 mt-2">{{ $enrolment->course->title }}</h1>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="list-group mt-4">
    @foreach($enrolment->course->lessons as $lesson)
        @php($progress = $enrolment->progress->firstWhere('course_lesson_id',$lesson->id))
        <div class="list-group-item d-flex justify-content-between align-items-center gap-3">
            <div><div class="fw-semibold">{{ $loop->iteration }}. {{ $lesson->title }}</div><small class="text-muted">{{ $lesson->duration_minutes }} minutes</small>
                @if($lesson->content)<div class="small mt-2">{!! nl2br(e($lesson->content->body)) !!}</div>@endif
            </div>
            @if($progress?->completed_at)<span class="badge bg-success">Completed</span>
            @else<form method="POST" action="{{ route('learning.lesson.complete',[$enrolment->course,$lesson]) }}">@csrf<button class="btn btn-sm btn-outline-primary">Mark complete</button></form>@endif
        </div>
    @endforeach
    </div>
</div>
@endsection
