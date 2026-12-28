@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Retention Outcome Measures</h1>
    <p class="text-muted">Track baseline, target and actual values over time.</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone.retention.outcome-measures.store') }}">@csrf
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Measure name</label><input class="form-control" name="measure_name" maxlength="180" required></div>
                <div class="col-md-2"><label class="form-label">Unit</label><input class="form-control" name="unit" maxlength="40" placeholder="e.g. %"></div>
                <div class="col-md-2"><label class="form-label">Baseline</label><input class="form-control" type="number" step="0.001" name="baseline_value"></div>
                <div class="col-md-2"><label class="form-label">Target</label><input class="form-control" type="number" step="0.001" name="target_value"></div>
                <div class="col-md-2"><label class="form-label">Actual</label><input class="form-control" type="number" step="0.001" name="actual_value"></div>
                <div class="col-md-3"><label class="form-label">Measured on</label><input class="form-control" type="date" name="measured_on" value="{{ now()->toDateString() }}" required></div>
                <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="tracking">Tracking</option><option value="on_target">On target</option><option value="below_target">Below target</option><option value="achieved">Achieved</option><option value="paused">Paused</option></select></div>
                <div class="col-md-6"><label class="form-label">Notes</label><input class="form-control" name="notes" maxlength="5000"></div>
            </div><button class="btn btn-primary mt-3">Save measure</button>
        </form>
    </div></div>
    <div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Date</th><th>Measure</th><th>Baseline</th><th>Target</th><th>Actual</th><th>Status</th><th></th></tr></thead>
        <tbody>@forelse($rows as $row)
        <tr><td>{{ $row->measured_on }}</td><td>{{ $row->measure_name }} @if($row->unit)<small class="text-muted">({{ $row->unit }})</small>@endif</td><td>{{ $row->baseline_value ?? '—' }}</td><td>{{ $row->target_value ?? '—' }}</td><td>{{ $row->actual_value ?? '—' }}</td><td>{{ ucwords(str_replace('_', ' ', $row->status)) }}</td><td class="text-end"><form method="POST" action="{{ route('focus-zone.retention.outcome-measures.destroy', $row->id) }}" onsubmit="return confirm('Delete this measure?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty<tr><td colspan="7" class="text-center text-muted py-4">No outcome measures recorded.</td></tr>@endforelse</tbody>
    </table></div><div class="card-body">{{ $rows->links() }}</div></div>
</div>
@endsection
