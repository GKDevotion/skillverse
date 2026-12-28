@extends('layouts.app')
@section('content')
<div class="container py-4">
 <div class="d-flex justify-content-between mb-3"><h3>Governance Communication Log</h3><a class="btn btn-primary" href="{{ route('focus-zone-retention-governance-communications.create') }}">Add record</a></div>
 @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
 <div class="table-responsive card"><table class="table table-hover mb-0"><thead><tr><th>ID</th><th>Subject</th><th>Audience</th><th>Channel</th><th>Sent date</th><th>Message summary</th><th>Actions</th></tr></thead><tbody>
 @forelse($records as $record)<tr><td>{{ $record->id }}</td><td>{{ $record->subject }}</td><td>{{ $record->audience }}</td><td>{{ $record->channel }}</td><td>{{ $record->sent_date }}</td><td>{{ $record->message_summary }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('focus-zone-retention-governance-communications.edit',$record) }}">Edit</a>
 <form class="d-inline" method="POST" action="{{ route('focus-zone-retention-governance-communications.destroy',$record) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete record?')">Delete</button></form></td></tr>
 @empty<tr><td colspan="7" class="text-center p-4">No records found.</td></tr>@endforelse
 </tbody></table></div><div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
