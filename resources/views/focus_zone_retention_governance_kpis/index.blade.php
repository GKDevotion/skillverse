@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Governance KPI Tracker</h3>
        <a class="btn btn-primary" href="{{ route('focus_zone_retention_governance_kpis.create') }}">Add record</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>ID</th><th>KPI name</th><th>Measurement unit</th><th>Target value</th><th>Actual value</th><th>Measurement date</th><th>Notes</th><th>Actions</th></tr></thead><tbody>
        @forelse($records as $record)
        <tr><td>{{ $record->id }}</td><td>{{ $record->kpi_name }}</td><td>{{ $record->measurement_unit }}</td><td>{{ $record->target_value }}</td><td>{{ $record->actual_value }}</td><td>{{ $record->measurement_date }}</td><td>{{ $record->notes }}</td><td class="text-nowrap">
            <a class="btn btn-sm btn-outline-primary" href="{{ route('focus_zone_retention_governance_kpis.edit', $record) }}">Edit</a>
            <form class="d-inline" method="POST" action="{{ route('focus_zone_retention_governance_kpis.destroy', $record) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
        </td></tr>
        @empty<tr><td colspan="8" class="text-center py-4 text-muted">No records found.</td></tr>@endforelse
        </tbody></table></div></div>
    <div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
