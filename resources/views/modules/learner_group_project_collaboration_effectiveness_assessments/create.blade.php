@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3">Learner Group Project Collaboration Effectiveness Assessments</h1>
    <p class="text-muted">Add a new record for review.</p>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('learner-group-project-collaboration-effectiveness-assessments.store') }}">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input id="title" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" maxlength="180" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary" type="submit">Save record</button>
            <a href="{{ route('learner-group-project-collaboration-effectiveness-assessments.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div></div>
</div>
@endsection
