@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Learning Paths</h1><p class="text-muted mb-4">Follow a structured sequence of courses toward a goal.</p>
    <div class="row g-3">
        @forelse($paths as $path)
            <div class="col-md-6 col-lg-4"><div class="card h-100"><div class="card-body">
                <span class="badge bg-light text-dark">{{ ucfirst($path->level) }} level</span>
                <h2 class="h5 mt-2"><a class="text-decoration-none" href="{{ route('learning-paths.show', $path->slug) }}">{{ $path->title }}</a></h2>
                <p class="text-muted">{{ \Illuminate\Support\Str::limit($path->description, 120) }}</p>
                <small class="text-muted">{{ $path->items_count }} courses</small>
            </div></div></div>
        @empty
            <div class="col-12"><div class="alert alert-light border">No published learning paths are available yet.</div></div>
        @endforelse
    </div>
    <div class="mt-3">{{ $paths->links() }}</div>
</div>
@endsection
