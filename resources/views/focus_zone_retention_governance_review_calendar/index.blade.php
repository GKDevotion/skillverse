@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Governance Review Calendar</h3>
        <a class="btn btn-primary" href="{{ route('focus_zone_retention_governance_review_calendar.create') }}">Add record</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>ID</th><th>Review title</th><th>Review type</th><th>Scheduled date</th><th>Review owner</th><th>Status</th><th>Notes</th><th>Actions</th></tr></thead><tbody>
        @forelse($records as $record)
        <tr><td>{{ $record->id }}</td><td>{{ $record->review_title }}</td><td>{{ $record->review_type }}</td><td>{{ $record->scheduled_date }}</td><td>{{ $record->review_owner }}</td><td>{{ $record->status }}</td><td>{{ $record->notes }}</td><td class="text-nowrap">
            <a class="btn btn-sm btn-outline-primary" href="{{ route('focus_zone_retention_governance_review_calendar.edit', $record) }}">Edit</a>
            <form class="d-inline" method="POST" action="{{ route('focus_zone_retention_governance_review_calendar.destroy', $record) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
        </td></tr>
        @empty<tr><td colspan="8" class="text-center py-4 text-muted">No records found.</td></tr>@endforelse
        </tbody></table></div></div>
    <div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
