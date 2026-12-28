@extends('layouts.app')
@section('content')
<div class="container py-4">
 <div class="d-flex justify-content-between align-items-center mb-3"><div><h3>Governance Recommendation Tracker</h3><p class="text-muted">Turn governance findings into owned, prioritised recommendations with target dates.</p></div><a class="btn btn-primary" href="{{ route('focus-zone-retention-governance-recommendations.create') }}">Add record</a></div>
 @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
 <div class="card"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>ID</th><th>Review reference</th><th>Recommendation</th><th>Priority</th><th>Owner name</th><th>Target date</th><th>Status</th><th>Actions</th></tr></thead><tbody>
 @forelse($records as $record)<tr><td>{{ $record->id }}</td><td>{{ $record->review_reference }}</td><td>{{ $record->recommendation }}</td><td>{{ $record->priority }}</td><td>{{ $record->owner_name }}</td><td>{{ $record->target_date }}</td><td>{{ $record->status }}</td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('focus-zone-retention-governance-recommendations.edit', $record) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('focus-zone-retention-governance-recommendations.destroy', $record) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
 @empty<tr><td colspan="8" class="text-center text-muted py-4">No records yet.</td></tr>@endforelse
 </tbody></table></div></div><div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
