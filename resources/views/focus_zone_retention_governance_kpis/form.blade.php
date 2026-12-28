@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h3>{{ isset($record) ? 'Edit' : 'Create' }} Governance KPI Tracker</h3>
    <div class="card mt-3"><div class="card-body">
        <form method="POST" action="{{ isset($record) ? route('focus_zone_retention_governance_kpis.update', $record) : route('focus_zone_retention_governance_kpis.store') }}">
            @csrf @if(isset($record)) @method('PUT') @endif
            <div class="mb-3"><label class="form-label">KPI name</label><input type="text" name="kpi_name" class="form-control" value="{{ old('kpi_name', $record->kpi_name ?? '') }}">@error('kpi_name')<div class="text-danger small">{{ $message }}</div>@enderror</div><div class="mb-3"><label class="form-label">Measurement unit</label><input type="text" name="measurement_unit" class="form-control" value="{{ old('measurement_unit', $record->measurement_unit ?? '') }}">@error('measurement_unit')<div class="text-danger small">{{ $message }}</div>@enderror</div><div class="mb-3"><label class="form-label">Target value</label><input type="number" name="target_value" class="form-control" value="{{ old('target_value', $record->target_value ?? '') }}">@error('target_value')<div class="text-danger small">{{ $message }}</div>@enderror</div><div class="mb-3"><label class="form-label">Actual value</label><input type="number" name="actual_value" class="form-control" value="{{ old('actual_value', $record->actual_value ?? '') }}">@error('actual_value')<div class="text-danger small">{{ $message }}</div>@enderror</div><div class="mb-3"><label class="form-label">Measurement date</label><input type="date" name="measurement_date" class="form-control" value="{{ old('measurement_date', isset($record) && $record->measurement_date ? $record->measurement_date->format('Y-m-d') : '') }}">@error('measurement_date')<div class="text-danger small">{{ $message }}</div>@enderror</div><div class="mb-3"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="3">{{ old('notes', $record->notes ?? '') }}</textarea>@error('notes')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <button class="btn btn-primary">Save</button>
            <a class="btn btn-outline-secondary" href="{{ route('focus_zone_retention_governance_kpis.index') }}">Cancel</a>
        </form>
    </div></div>
</div>
@endsection
