@extends('layouts.app')
@section('content')
<div class="container py-4">
 <div class="d-flex justify-content-between align-items-center mb-3"><div><h3>Governance Review Sign-off</h3><p class="text-muted">Capture a user's review decision and sign-off record for a governance review.</p></div><a class="btn btn-primary" href="{{ route('focus-zone-retention-governance-signoffs.create') }}">Add record</a></div>
 @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
 <div class="card"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>ID</th><th>Review reference</th><th>Review period</th><th>Decision</th><th>Signed by</th><th>Sign-off date</th><th>Comments</th><th>Actions</th></tr></thead><tbody>
 @forelse($records as $record)<tr><td>{{ $record->id }}</td><td>{{ $record->review_reference }}</td><td>{{ $record->review_period }}</td><td>{{ $record->decision }}</td><td>{{ $record->signed_by }}</td><td>{{ $record->signed_at }}</td><td>{{ $record->comments }}</td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('focus-zone-retention-governance-signoffs.edit', $record) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('focus-zone-retention-governance-signoffs.destroy', $record) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
 @empty<tr><td colspan="8" class="text-center text-muted py-4">No records yet.</td></tr>@endforelse
 </tbody></table></div></div><div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
