@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Learning Resource Analytical Reasoning Development Assessments</h1>
            <p class="text-muted mb-0">Review and manage learner development records.</p>
        </div>
        <a href="{{ route('learning-resource-analytical-reasoning-development-assessments.create') }}" class="btn btn-primary">Add record</a>
    </div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Title</th><th>Learner</th><th>Status</th><th>Score</th><th>Created</th></tr></thead>
                <tbody>
                @forelse($records as $record)
                    <tr>
                        <td><a href="{{ route('learning-resource-analytical-reasoning-development-assessments.show', $record) }}">{{ $record->title ?: 'Untitled record' }}</a></td>
                        <td>{{ $record->user?->name ?? '—' }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst($record->status) }}</span></td>
                        <td>{{ $record->score ?? '—' }}</td>
                        <td>{{ $record->created_at?->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No records available yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
