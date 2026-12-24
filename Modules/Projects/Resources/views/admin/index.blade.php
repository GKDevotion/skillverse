@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Project Review Queue</h1>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="btn-group mb-3">
        @foreach(['pending'=>'Pending','approved'=>'Approved','rejected'=>'Rejected','all'=>'All'] as $key=>$label)
            <a class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route('admin.project-reviews.index', ['status'=>$key]) }}">{{ $label }}</a>
        @endforeach
    </div>
    @forelse($projects as $project)
        <div class="card mb-3"><div class="card-body">
            <div class="d-flex justify-content-between"><div><h2 class="h5 mb-1">{{ $project->title }}</h2><small class="text-muted">By {{ $project->user->name ?? 'Unknown user' }} · {{ $project->created_at->format('d M Y') }}</small></div><span class="badge bg-secondary">{{ ucfirst($project->status) }}</span></div>
            <p class="mt-3 mb-2">{{ $project->summary }}</p>
            @if($project->project_url)<a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer">Project link</a>@endif
            @if($project->repository_url)<span class="mx-2">·</span><a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer">Repository</a>@endif
            <form method="POST" action="{{ route('admin.project-reviews.update', $project) }}" class="row g-2 align-items-end mt-3">
                @csrf @method('PATCH')
                <div class="col-md-3"><label class="form-label">Decision</label><select class="form-select" name="status">
                    @foreach(['pending'=>'Pending','approved'=>'Approved','rejected'=>'Rejected'] as $key=>$label)<option value="{{ $key }}" @selected($project->status === $key)>{{ $label }}</option>@endforeach
                </select></div>
                <div class="col-md-5"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_public" value="1" id="public-{{ $project->id }}" @checked($project->is_public)><label class="form-check-label" for="public-{{ $project->id }}">Show in public showcase (only when approved)</label></div></div>
                <div class="col-md-4"><button class="btn btn-primary">Save Review</button></div>
            </form>
        </div></div>
    @empty<div class="alert alert-light border">No projects in this review view.</div>@endforelse
    {{ $projects->links() }}
</div>
@endsection
