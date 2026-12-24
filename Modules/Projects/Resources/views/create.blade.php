@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:850px">
    <h1 class="h3">Submit a Learning Project</h1>
    <p class="text-muted">Submissions are reviewed before appearing publicly.</p>
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('projects.store') }}" class="card card-body">@csrf
        <label class="form-label">Project title</label><input class="form-control mb-3" name="title" value="{{ old('title') }}" required maxlength="191">
        <label class="form-label">Short summary</label><textarea class="form-control mb-3" name="summary" rows="3" required>{{ old('summary') }}</textarea>
        <label class="form-label">Description</label><textarea class="form-control mb-3" name="description" rows="6">{{ old('description') }}</textarea>
        <label class="form-label">Live project URL (optional)</label><input class="form-control mb-3" type="url" name="project_url" value="{{ old('project_url') }}">
        <label class="form-label">Repository URL (optional)</label><input class="form-control mb-3" type="url" name="repository_url" value="{{ old('repository_url') }}">
        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_public" value="1" id="is_public" @checked(old('is_public'))><label class="form-check-label" for="is_public">Request public showcase after approval</label></div>
        <button class="btn btn-primary" type="submit">Submit for Review</button>
    </form>
</div>
@endsection
