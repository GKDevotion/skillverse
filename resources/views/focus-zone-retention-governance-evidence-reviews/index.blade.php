@extends('layouts.app')
@section('content')
<div class="container py-4">
 <div class="d-flex justify-content-between mb-3"><h3>Governance Evidence Reviews</h3><a class="btn btn-primary" href="{{ route('focus-zone-retention-governance-evidence-reviews.create') }}">Add record</a></div>
 @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
 <div class="table-responsive card"><table class="table table-hover mb-0"><thead><tr><th>ID</th><th>Evidence reference</th><th>Reviewer name</th><th>Review outcome</th><th>Review date</th><th>Review notes</th><th>Actions</th></tr></thead><tbody>
 @forelse($records as $record)<tr><td>{{ $record->id }}</td><td>{{ $record->evidence_reference }}</td><td>{{ $record->reviewer_name }}</td><td>{{ $record->review_outcome }}</td><td>{{ $record->review_date }}</td><td>{{ $record->notes }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('focus-zone-retention-governance-evidence-reviews.edit',$record) }}">Edit</a>
 <form class="d-inline" method="POST" action="{{ route('focus-zone-retention-governance-evidence-reviews.destroy',$record) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete record?')">Delete</button></form></td></tr>
 @empty<tr><td colspan="7" class="text-center p-4">No records found.</td></tr>@endforelse
 </tbody></table></div><div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
