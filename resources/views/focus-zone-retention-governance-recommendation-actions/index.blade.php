@extends('layouts.app')
@section('content')
<div class="container py-4">
 <div class="d-flex justify-content-between mb-3"><h3>Recommendation Action Log</h3><a class="btn btn-primary" href="{{ route('focus-zone-retention-governance-recommendation-actions.create') }}">Add record</a></div>
 @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
 <div class="table-responsive card"><table class="table table-hover mb-0"><thead><tr><th>ID</th><th>Recommendation reference</th><th>Action title</th><th>Action owner</th><th>Due date</th><th>Status</th><th>Notes</th><th>Actions</th></tr></thead><tbody>
 @forelse($records as $record)<tr><td>{{ $record->id }}</td><td>{{ $record->recommendation_reference }}</td><td>{{ $record->action_title }}</td><td>{{ $record->action_owner }}</td><td>{{ $record->due_date }}</td><td>{{ $record->status }}</td><td>{{ $record->notes }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('focus-zone-retention-governance-recommendation-actions.edit',$record) }}">Edit</a>
 <form class="d-inline" method="POST" action="{{ route('focus-zone-retention-governance-recommendation-actions.destroy',$record) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete record?')">Delete</button></form></td></tr>
 @empty<tr><td colspan="8" class="text-center p-4">No records found.</td></tr>@endforelse
 </tbody></table></div><div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
