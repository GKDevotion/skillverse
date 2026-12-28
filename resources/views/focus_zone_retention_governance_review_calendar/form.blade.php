@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h3>{{ isset($record) ? 'Edit' : 'Create' }} Governance Review Calendar</h3>
    <div class="card mt-3"><div class="card-body">
        <form method="POST" action="{{ isset($record) ? route('focus_zone_retention_governance_review_calendar.update', $record) : route('focus_zone_retention_governance_review_calendar.store') }}">
            @csrf @if(isset($record)) @method('PUT') @endif
            <div class="mb-3"><label class="form-label">Review title</label><input type="text" name="review_title" class="form-control" value="{{ old('review_title', $record->review_title ?? '') }}">@error('review_title')<div class="text-danger small">{{ $message }}</div>@enderror</div><div class="mb-3"><label class="form-label">Review type</label><input type="text" name="review_type" class="form-control" value="{{ old('review_type', $record->review_type ?? '') }}">@error('review_type')<div class="text-danger small">{{ $message }}</div>@enderror</div><div class="mb-3"><label class="form-label">Scheduled date</label><input type="date" name="scheduled_date" class="form-control" value="{{ old('scheduled_date', isset($record) && $record->scheduled_date ? $record->scheduled_date->format('Y-m-d') : '') }}">@error('scheduled_date')<div class="text-danger small">{{ $message }}</div>@enderror</div><div class="mb-3"><label class="form-label">Review owner</label><input type="text" name="review_owner" class="form-control" value="{{ old('review_owner', $record->review_owner ?? '') }}">@error('review_owner')<div class="text-danger small">{{ $message }}</div>@enderror</div><div class="mb-3"><label class="form-label">Status</label><select name="status" class="form-select" required><option value="Draft" @selected(old("status", $record->status ?? "") === "Draft")>Draft</option><option value="In Progress" @selected(old("status", $record->status ?? "") === "In Progress")>In Progress</option><option value="Completed" @selected(old("status", $record->status ?? "") === "Completed")>Completed</option><option value="On Hold" @selected(old("status", $record->status ?? "") === "On Hold")>On Hold</option></select>@error('status')<div class="text-danger small">{{ $message }}</div>@enderror</div><div class="mb-3"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="3">{{ old('notes', $record->notes ?? '') }}</textarea>@error('notes')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <button class="btn btn-primary">Save</button>
            <a class="btn btn-outline-secondary" href="{{ route('focus_zone_retention_governance_review_calendar.index') }}">Cancel</a>
        </form>
    </div></div>
</div>
@endsection
