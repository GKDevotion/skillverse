@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-4">My learning</h1>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="row g-3">
    @forelse($enrolments as $enrolment)
        @php($total = $enrolment->course->lessons->count())
        @php($done = $enrolment->progress->whereNotNull('completed_at')->count())
        @php($percent = $total ? (int) round($done / $total * 100) : 0)
        <div class="col-md-6"><div class="card border-0 shadow-sm h-100"><div class="card-body"><h2 class="h5">{{ $enrolment->course->title }}</h2><div class="progress my-3" style="height:8px"><div class="progress-bar" style="width:{{ $percent }}%"></div></div><div class="small text-muted mb-3">{{ $percent }}% complete · {{ $done }}/{{ $total }} lessons</div><a href="{{ route('learning.learn',$enrolment->course) }}" class="btn btn-primary btn-sm">Open course</a></div></div></div>
    @empty<div class="col-12"><div class="alert alert-light border">You have not enrolled in a course yet. <a href="{{ route('learning.courses.index') }}">Explore courses</a>.</div></div>@endforelse
    </div><div class="mt-4">{{ $enrolments->links() }}</div>
</div>
@endsection
