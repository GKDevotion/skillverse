@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Governance Risk Assessments</h3>
        <a class="btn btn-primary" href="{{ route('focus_zone_retention_governance_risk_assessments.create') }}">Add record</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>ID</th><th>Risk reference</th><th>Risk title</th><th>Likelihood</th><th>Impact</th><th>Mitigation plan</th><th>Review date</th><th>Actions</th></tr></thead><tbody>
        @forelse($records as $record)
        <tr><td>{{ $record->id }}</td><td>{{ $record->risk_reference }}</td><td>{{ $record->risk_title }}</td><td>{{ $record->likelihood }}</td><td>{{ $record->impact }}</td><td>{{ $record->mitigation }}</td><td>{{ $record->review_date }}</td><td class="text-nowrap">
            <a class="btn btn-sm btn-outline-primary" href="{{ route('focus_zone_retention_governance_risk_assessments.edit', $record) }}">Edit</a>
            <form class="d-inline" method="POST" action="{{ route('focus_zone_retention_governance_risk_assessments.destroy', $record) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
        </td></tr>
        @empty<tr><td colspan="8" class="text-center py-4 text-muted">No records found.</td></tr>@endforelse
        </tbody></table></div></div>
    <div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
