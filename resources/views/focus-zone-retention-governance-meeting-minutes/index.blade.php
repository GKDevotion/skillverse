@extends('layouts.app')
@section('content')
<div class="container py-4">
 <div class="d-flex justify-content-between mb-3"><h3>Governance Meeting Minutes</h3><a class="btn btn-primary" href="{{ route('focus-zone-retention-governance-meeting-minutes.create') }}">Add record</a></div>
 @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
 <div class="table-responsive card"><table class="table table-hover mb-0"><thead><tr><th>ID</th><th>Meeting title</th><th>Meeting date</th><th>Attendees</th><th>Decisions</th><th>Follow-up actions</th><th>Actions</th></tr></thead><tbody>
 @forelse($records as $record)<tr><td>{{ $record->id }}</td><td>{{ $record->meeting_title }}</td><td>{{ $record->meeting_date }}</td><td>{{ $record->attendees }}</td><td>{{ $record->decisions }}</td><td>{{ $record->follow_up }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('focus-zone-retention-governance-meeting-minutes.edit',$record) }}">Edit</a>
 <form class="d-inline" method="POST" action="{{ route('focus-zone-retention-governance-meeting-minutes.destroy',$record) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete record?')">Delete</button></form></td></tr>
 @empty<tr><td colspan="7" class="text-center p-4">No records found.</td></tr>@endforelse
 </tbody></table></div><div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
