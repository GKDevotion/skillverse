@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h3>{{ isset($record) ? 'Edit' : 'Create' }} Governance Audit Findings</h3>
    <div class="card mt-3"><div class="card-body">
        <form method="POST" action="{{ isset($record) ? route('focus_zone_retention_governance_audit_findings.update', $record) : route('focus_zone_retention_governance_audit_findings.store') }}">
            @csrf @if(isset($record)) @method('PUT') @endif
            <div class="mb-3"><label class="form-label">Audit reference</label><input type="text" name="audit_reference" class="form-control" value="{{ old('audit_reference', $record->audit_reference ?? '') }}">@error('audit_reference')<div class="text-danger small">{{ $message }}</div>@enderror</div><div class="mb-3"><label class="form-label">Finding title</label><input type="text" name="finding_title" class="form-control" value="{{ old('finding_title', $record->finding_title ?? '') }}">@error('finding_title')<div class="text-danger small">{{ $message }}</div>@enderror</div><div class="mb-3"><label class="form-label">Finding detail</label><textarea name="finding_detail" class="form-control" rows="3">{{ old('finding_detail', $record->finding_detail ?? '') }}</textarea>@error('finding_detail')<div class="text-danger small">{{ $message }}</div>@enderror</div><div class="mb-3"><label class="form-label">Severity</label><select name="severity" class="form-select" required><option value="Low" @selected(old("severity", $record->severity ?? "") === "Low")>Low</option><option value="Medium" @selected(old("severity", $record->severity ?? "") === "Medium")>Medium</option><option value="High" @selected(old("severity", $record->severity ?? "") === "High")>High</option><option value="Critical" @selected(old("severity", $record->severity ?? "") === "Critical")>Critical</option></select>@error('severity')<div class="text-danger small">{{ $message }}</div>@enderror</div><div class="mb-3"><label class="form-label">Recommendation</label><textarea name="recommendation" class="form-control" rows="3">{{ old('recommendation', $record->recommendation ?? '') }}</textarea>@error('recommendation')<div class="text-danger small">{{ $message }}</div>@enderror</div><div class="mb-3"><label class="form-label">Target date</label><input type="date" name="target_date" class="form-control" value="{{ old('target_date', isset($record) && $record->target_date ? $record->target_date->format('Y-m-d') : '') }}">@error('target_date')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <button class="btn btn-primary">Save</button>
            <a class="btn btn-outline-secondary" href="{{ route('focus_zone_retention_governance_audit_findings.index') }}">Cancel</a>
        </form>
    </div></div>
</div>
@endsection
