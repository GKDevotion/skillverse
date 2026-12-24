@extends('layouts.public')
@section('content')
<section class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8"><p class="small text-muted text-uppercase">{{ ucfirst($course->level) }} course</p><h1 class="display-6">{{ $course->title }}</h1><p class="lead text-muted">{{ $course->short_description }}</p><div class="mt-4">{!! nl2br(e($course->description)) !!}</div>
            <h2 class="h4 mt-5">Course curriculum</h2>
            <div class="list-group">@foreach($course->lessons as $lesson)<div class="list-group-item d-flex justify-content-between"><span>{{ $loop->iteration }}. {{ $lesson->title }}</span><small class="text-muted">{{ $lesson->duration_minutes }} min</small></div>@endforeach</div>
        </div>
        <aside class="col-lg-4"><div class="card border-0 shadow-sm"><div class="card-body">
            <h2 class="h5">Start learning</h2>
            @auth
                @if($enrolment)<a class="btn btn-primary w-100" href="{{ route('learning.learn',$course) }}">Continue learning</a>
                @else<form method="POST" action="{{ route('learning.enrol',$course) }}">@csrf<button class="btn btn-primary w-100">Enrol for free</button></form>@endif
            @else<a href="{{ route('login') }}" class="btn btn-primary w-100">Sign in to enrol</a>@endauth
        </div></div></aside>
    </div>
</section>
@endsection
