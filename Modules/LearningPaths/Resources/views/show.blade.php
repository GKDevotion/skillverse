@extends('layouts.app')
@section('content')
<div class="container py-4">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <a href="{{ route('learning-paths.index') }}" class="text-decoration-none">&larr; All learning paths</a>
    <h1 class="h3 mt-3">{{ $path->title }}</h1>
    <p class="text-muted">{{ $path->description }}</p>
    <div class="card mb-3"><div class="card-header">Course sequence</div><ol class="list-group list-group-numbered list-group-flush">
        @forelse($path->items as $item)
            <li class="list-group-item">Course #{{ $item->course_id }}</li>
        @empty
            <li class="list-group-item text-muted">Courses will be added soon.</li>
        @endforelse
    </ol></div>
    @auth
        @if(!$enrolled)
            <form method="POST" action="{{ route('learning-paths.start', $path) }}">@csrf
                <button class="btn btn-primary" type="submit">Add to My Learning Plan</button>
            </form>
        @else
            <span class="badge bg-success">Added to your learning plan</span>
        @endif
    @else
        <a class="btn btn-primary" href="{{ route('login') }}">Sign in to start this path</a>
    @endauth
</div>
@endsection
