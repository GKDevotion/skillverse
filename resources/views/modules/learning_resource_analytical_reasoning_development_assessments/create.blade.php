@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Add Learning Resource Analytical Reasoning Development Assessments</h1>
    <form method="POST" action="{{ route('learning-resource-analytical-reasoning-development-assessments.store') }}" class="card card-body border-0 shadow-sm">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="title">Title</label>
            <input id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" maxlength="180">
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="description">Description / evidence</label>
            <textarea id="description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Save record</button>
            <a class="btn btn-outline-secondary" href="{{ route('learning-resource-analytical-reasoning-development-assessments.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection
