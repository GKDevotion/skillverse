@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Governance Remediation Plans</h3>
        <a class="btn btn-primary" href="{{ route('focus_zone_retention_governance_remediation_plans.create') }}">Add record</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>ID</th><th>Finding reference</th><th>Plan title</th><th>Action owner</th><th>Target date</th><th>Progress status</th><th>Plan details</th><th>Actions</th></tr></thead><tbody>
        @forelse($records as $record)
        <tr><td>{{ $record->id }}</td><td>{{ $record->finding_reference }}</td><td>{{ $record->plan_title }}</td><td>{{ $record->action_owner }}</td><td>{{ $record->target_date }}</td><td>{{ $record->progress_status }}</td><td>{{ $record->plan_details }}</td><td class="text-nowrap">
            <a class="btn btn-sm btn-outline-primary" href="{{ route('focus_zone_retention_governance_remediation_plans.edit', $record) }}">Edit</a>
            <form class="d-inline" method="POST" action="{{ route('focus_zone_retention_governance_remediation_plans.destroy', $record) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
        </td></tr>
        @empty<tr><td colspan="8" class="text-center py-4 text-muted">No records found.</td></tr>@endforelse
        </tbody></table></div></div>
    <div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
