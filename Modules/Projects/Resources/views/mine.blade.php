@extends('layouts.app')
@section('content')
<div class="container py-4">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h3">My Projects</h1><a class="btn btn-primary" href="{{ route('projects.create') }}">New Project</a></div>
    @forelse($projects as $project)
        <div class="card mb-2"><div class="card-body d-flex justify-content-between">
            <div><strong>{{ $project->title }}</strong><p class="text-muted mb-0">{{ \Illuminate\Support\Str::limit($project->summary, 100) }}</p></div>
            <span class="badge {{ $project->status === 'approved' ? 'bg-success' : ($project->status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">{{ ucfirst($project->status) }}</span>
        </div></div>
    @empty<div class="alert alert-light border">You have not submitted a project yet.</div>@endforelse
    {{ $projects->links() }}
</div>
@endsection
