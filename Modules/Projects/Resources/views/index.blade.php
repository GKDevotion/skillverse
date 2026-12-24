@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h1 class="h3 mb-1">Community Projects</h1><p class="text-muted mb-0">Explore work shared by SkillVerse learners.</p></div>
        @auth<a href="{{ route('projects.create') }}" class="btn btn-primary">Submit a Project</a>@endauth
    </div>
    <div class="row g-3">
        @forelse($projects as $project)
            <div class="col-md-6 col-lg-4"><div class="card h-100"><div class="card-body">
                <h2 class="h5"><a class="text-decoration-none" href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a></h2>
                <p class="text-muted">{{ \Illuminate\Support\Str::limit($project->summary, 140) }}</p>
                <small class="text-muted">By {{ $project->user->name ?? 'SkillVerse learner' }}</small>
            </div></div></div>
        @empty
            <div class="col-12"><div class="alert alert-light border">No public projects have been approved yet.</div></div>
        @endforelse
    </div>
    <div class="mt-3">{{ $projects->links() }}</div>
</div>
@endsection
