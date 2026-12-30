@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Add Learning Activity Critical Reflection Development Reviews</h1>
    <form method="POST" action="{{ route('learning-activity-critical-reflection-development-reviews.store') }}" class="card card-body border-0 shadow-sm">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="title">Title</label>
            <input id="title" name="title" class="form-control" value="{{ old('title') }}" maxlength="180">
        </div>
        <div class="mb-3">
            <label class="form-label" for="description">Description / evidence</label>
            <textarea id="description" name="description" rows="5" class="form-control">{{ old('description') }}</textarea>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Save record</button>
            <a class="btn btn-outline-secondary" href="{{ route('learning-activity-critical-reflection-development-reviews.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection
