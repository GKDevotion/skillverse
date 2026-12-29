@extends('layouts.app')
@section('content')
<div class="container py-4"><div class="d-flex justify-content-between mb-3"><h1 class="h4">Learning Activity Practical Skill Confidence Reviews</h1><a class="btn btn-primary" href="{{ route('learning-activity-practical-skill-confidence-reviews.create') }}">Add review</a></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="table-responsive"><table class="table"><thead><tr><th>Title</th><th>Rating</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($records as $record)<tr><td>{{ $record->title ?: 'Untitled' }}</td><td>{{ $record->rating ?? '—' }}</td><td>{{ $record->status }}</td><td><a href="{{ route('learning-activity-practical-skill-confidence-reviews.show',$record) }}">View</a></td></tr>@empty<tr><td colspan="4">No records found.</td></tr>@endforelse
</tbody></table></div>{{ $records->links() }}</div>
@endsection
