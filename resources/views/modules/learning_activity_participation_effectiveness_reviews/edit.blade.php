@extends('layouts.app')
@section('content')
<div class="container py-4"><h3 class="mb-3">Edit Learning Activity Participation Effectiveness Reviews</h3><form method="POST" action="{{ route('sv.p722.update', $record) }}">@method('PUT')@csrf
<div class="mb-3">
    <label class="form-label">Title</label>
    <input name="title" class="form-control" maxlength="180" required value="{{ old('title', $record->title ?? '') }}">
    @error('title')<div class="text-danger small">{{ $message }}</div>@enderror
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Reference code</label>
        <input name="reference_code" class="form-control" maxlength="80" value="{{ old('reference_code', $record->reference_code ?? '') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            @foreach(['draft'=>'Draft','in_progress'=>'In progress','completed'=>'Completed','on_hold'=>'On hold'] as $value=>$label)
                <option value="{{ $value }}" @selected(old('status', $record->status ?? 'draft') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Review date</label>
    <input type="date" name="review_date" class="form-control" value="{{ old('review_date', isset($record) && $record->review_date ? $record->review_date->format('Y-m-d') : '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Notes</label>
    <textarea name="notes" class="form-control" rows="4" maxlength="10000">{{ old('notes', $record->notes ?? '') }}</textarea>
</div>
<button class="btn btn-primary">Save</button>
<a href="{{ route('sv.p722.index') }}" class="btn btn-outline-secondary">Cancel</a>
</form></div>
@endsection
