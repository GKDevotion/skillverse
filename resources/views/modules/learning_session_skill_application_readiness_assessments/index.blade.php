@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4">Learning Session Skill Application Readiness Assessments</h1>
        <a class="btn btn-primary" href="{{ route('learning-session-skill-application-readiness-assessments.create') }}">Add review</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card"><div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>Title</th><th>Rating</th><th>Status</th><th>Created</th><th></th></tr></thead>
        <tbody>
        @forelse($records as $record)
            <tr>
                <td>{{ $record->title ?: 'Untitled' }}</td>
                <td>{{ $record->rating ?? '—' }}</td>
                <td>{{ str_replace('_', ' ', ucfirst($record->status)) }}</td>
                <td>{{ $record->created_at?->format('d M Y') }}</td>
                <td><a href="{{ route('learning-session-skill-application-readiness-assessments.show', $record) }}">View</a></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center py-4">No records found.</td></tr>
        @endforelse
        </tbody>
    </table></div></div>
    <div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
