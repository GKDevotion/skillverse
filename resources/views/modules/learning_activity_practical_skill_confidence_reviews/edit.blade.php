@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4">Edit Learning Activity Practical Skill Confidence Reviews</h1><form method="POST" action="{{ route('learning-activity-practical-skill-confidence-reviews.update',$record) }}">@csrf @method('PUT')
<div class="mb-3"><label class="form-label">Title</label><input class="form-control" name="title" maxlength="180" value="{{ old('title', $record->title ?? '') }}"></div>
<div class="mb-3"><label class="form-label">Review notes</label><textarea class="form-control" name="review_notes" rows="4">{{ old('review_notes', $record->review_notes ?? '') }}</textarea></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Rating (1–5)</label><input class="form-control" type="number" min="1" max="5" name="rating" value="{{ old('rating', $record->rating ?? '') }}"></div>
<div class="col-md-6 mb-3"><label class="form-label">Status</label><select class="form-select" name="status">@foreach(['pending'=>'Pending','in_progress'=>'In progress','completed'=>'Completed'] as $v=>$label)<option value="{{ $v }}" @selected(old('status',$record->status ?? 'pending')===$v)>{{ $label }}</option>@endforeach</select></div></div>
<button class="btn btn-primary">Update</button></form></div>
@endsection
