@extends('layouts.app')
@section('content')
<div class="container py-4"><div class="card"><div class="card-header"><h4 class="mb-0">Edit Learner Collaborative Learning Contribution Assessments</h4></div>
<div class="card-body"><form method="POST" action="{{ route('sv.p739.update', $record) }}">@csrf @method('PUT')
<div class="mb-3">
    <label class="form-label">Title <span class="text-danger">*</span></label>
    <input name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $record->title ?? '') }}" required maxlength="180">
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="row">
    <div class="col-md-6 mb-3"><label class="form-label">Reference code</label><input name="reference_code" class="form-control" value="{{ old('reference_code', $record->reference_code ?? '') }}" maxlength="80"></div>
    <div class="col-md-6 mb-3"><label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            @foreach(['pending' => 'Pending', 'in_progress' => 'In progress', 'completed' => 'Completed'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $record->status ?? 'pending') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mb-3"><label class="form-label">Review date</label><input type="date" name="review_date" class="form-control" value="{{ old('review_date', isset($record) && $record->review_date ? $record->review_date->format('Y-m-d') : '') }}"></div>
<div class="mb-3"><label class="form-label">Notes</label><textarea name="notes" rows="4" class="form-control">{{ old('notes', $record->notes ?? '') }}</textarea></div>

<div class="d-flex gap-2"><button class="btn btn-primary">Update record</button><a href="{{ route('sv.p739.index') }}" class="btn btn-light">Cancel</a></div>
</form></div></div></div>
@endsection
