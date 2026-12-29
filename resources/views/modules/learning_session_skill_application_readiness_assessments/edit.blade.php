@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4 mb-3">Edit Learning Session Skill Application Readiness Assessments</h1>
<form method="POST" action="{{ route('learning-session-skill-application-readiness-assessments.update', $record) }}}}">
@csrf
@method('PUT')
<div class="mb-3">
    <label class="form-label" for="title">Title</label>
    <input class="form-control" id="title" name="title" maxlength="180" value="{{ old('title', $record->title ?? '') }}">
    @error('title')<div class="text-danger small">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label" for="review_notes">Review notes</label>
    <textarea class="form-control" id="review_notes" name="review_notes" rows="4">{{ old('review_notes', $record->review_notes ?? '') }}</textarea>
    @error('review_notes')<div class="text-danger small">{{ $message }}</div>@enderror
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="rating">Rating (1–5)</label>
        <input class="form-control" type="number" min="1" max="5" id="rating" name="rating" value="{{ old('rating', $record->rating ?? '') }}">
        @error('rating')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="status">Status</label>
        <select class="form-select" id="status" name="status">
            @foreach(['pending' => 'Pending', 'in_progress' => 'In progress', 'completed' => 'Completed'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $record->status ?? 'pending') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
</div>

<button class="btn btn-primary">Update</button>
<a class="btn btn-outline-secondary" href="{{ route("learning-session-skill-application-readiness-assessments.index") }}">Cancel</a>
</form></div>
@endsection
