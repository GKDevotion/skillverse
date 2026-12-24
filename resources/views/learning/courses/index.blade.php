@extends('layouts.public')
@section('content')
<section class="container py-5">
    <div class="mb-4"><p class="small text-uppercase text-muted mb-1">Learn at your pace</p><h1 class="h2">Explore courses</h1></div>
    <form class="mb-4"><div class="input-group"><input name="q" class="form-control" value="{{ request('q') }}" placeholder="Search courses"><button class="btn btn-primary">Search</button></div></form>
    <div class="row g-4">
    @forelse($courses as $course)
        <div class="col-md-6 col-lg-4"><div class="card h-100 border-0 shadow-sm">
            @if($course->thumbnail_path)<img src="{{ asset('storage/'.$course->thumbnail_path) }}" class="card-img-top" style="height:180px;object-fit:cover" alt="{{ $course->title }}">@endif
            <div class="card-body"><span class="small text-muted">{{ ucfirst($course->level) }} · {{ $course->lessons_count }} lessons</span><h2 class="h5 mt-2">{{ $course->title }}</h2><p class="text-muted">{{ $course->short_description }}</p><a href="{{ route('learning.courses.show',$course) }}" class="btn btn-outline-primary">View course</a></div>
        </div></div>
    @empty<div class="col-12"><div class="alert alert-light border">Courses will appear here soon.</div></div>@endforelse
    </div><div class="mt-4">{{ $courses->links() }}</div>
</section>
@endsection
