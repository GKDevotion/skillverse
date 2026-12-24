@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:900px">
    <a href="{{ route('projects.index') }}" class="text-decoration-none">&larr; Community projects</a>
    <h1 class="h2 mt-3">{{ $project->title }}</h1>
    <p class="text-muted">By {{ $project->user->name ?? 'SkillVerse learner' }}</p>
    <p class="lead">{{ $project->summary }}</p>
    @if($project->description)<div class="mb-4">{!! nl2br(e($project->description)) !!}</div>@endif
    <div class="d-flex gap-2 flex-wrap">
        @if($project->project_url)<a class="btn btn-primary" href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer">View Project</a>@endif
        @if($project->repository_url)<a class="btn btn-outline-secondary" href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer">View Repository</a>@endif
    </div>
</div>
@endsection
